<?php
// This file is part of VPL for Moodle - http://vpl.dis.ulpgc.es/
//
// VPL for Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// VPL for Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with VPL for Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Unit tests for class mod_vpl_submission mod/vpl/vpl_submission.class.php
 *
 * @package mod_vpl
 * @copyright Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author Juan Carlos Rodríguez-del-Pino <jcrodriguez@dis.ulpgc.es>
 */

namespace mod_vpl;

use mod_vpl\similarity\preprocess;
use mod_vpl_submission;
use mod_vpl_submission_CE;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/vpl/lib.php');
require_once($CFG->dirroot . '/mod/vpl/locallib.php');
require_once($CFG->dirroot . '/mod/vpl/vpl.class.php');
require_once($CFG->dirroot . '/mod/vpl/vpl_submission_CE.class.php');

use mod_vpl\tests\base_fixture;
use mod_vpl\tests\testable_submission_ce;

/**
 * Unit tests for submission class.
 * @group mod_vpl
 * @group mod_vpl_submission
 */
final class submission_test extends base_fixture {
    /**
     * Method to create test fixture
     */
    protected function setup(): void {
        parent::setup();
        $this->setupinstances();
    }

    /**
     * Teachers need a shared group or an override capability to read submissions.
     *
     * @dataProvider separate_groups_access_provider
     * @covers \mod_vpl_submission::__construct
     * @param array $teachergroups Group indexes for the teacher.
     * @param array $studentgroups Group indexes for the student.
     * @param bool $accessallgroups Whether the teacher can access all Moodle groups.
     * @param bool $manage Whether the teacher can manage the VPL activity.
     * @param bool $allowed Whether access should be granted.
     * @param bool $userecord Whether to construct from a record instead of an ID.
     * @param bool $update Whether to check live-update authorization instead.
     */
    public function test_separate_groups_submission_access(
        array $teachergroups,
        array $studentgroups,
        bool $accessallgroups,
        bool $manage,
        bool $allowed,
        bool $userecord,
        bool $update = false
    ): void {
        global $DB;
        $this->setAdminUser();
        $instance = $this->getDataGenerator()->create_module('vpl', [
            'course' => $this->course->id,
            'groupmode' => SEPARATEGROUPS,
        ]);
        $vpl = new \mod_vpl($instance->cmid);
        $teacher = $this->teachers[0];
        $student = $this->students[0];
        foreach ($this->groups as $group) {
            groups_remove_member($group->id, $teacher->id);
            groups_remove_member($group->id, $student->id);
        }
        foreach ($teachergroups as $index) {
            $this->assertTrue(groups_add_member($this->groups[$index]->id, $teacher->id));
        }
        foreach ($studentgroups as $index) {
            $this->assertTrue(groups_add_member($this->groups[$index]->id, $student->id));
        }
        $roleid = $DB->get_field('role', 'id', ['shortname' => 'teacher'], MUST_EXIST);
        $context = $vpl->get_context();
        assign_capability(
            'moodle/site:accessallgroups',
            $accessallgroups ? CAP_ALLOW : CAP_PREVENT,
            $roleid,
            $context->id,
            true
        );
        assign_capability(
            VPL_MANAGE_CAPABILITY,
            $manage ? CAP_ALLOW : CAP_PREVENT,
            $roleid,
            $context->id,
            true
        );

        $this->setUser($student);
        $files = ['main.c' => 'int main() {}'];
        $error = '';
        $submissionid = $vpl->add_submission($student->id, $files, '', $error);
        $this->assertNotFalse($submissionid, $error);
        $record = $DB->get_record('vpl_submissions', ['id' => $submissionid], '*', MUST_EXIST);

        $this->setUser($teacher);
        $this->assertTrue($vpl->is_separate_group());
        $this->assertTrue($vpl->has_capability(VPL_GRADE_CAPABILITY));
        $this->assertSame($accessallgroups, has_capability('moodle/site:accessallgroups', $context));
        $this->assertSame($manage, $vpl->has_capability(VPL_MANAGE_CAPABILITY));
        if (!$allowed) {
            $this->expectException(\moodle_exception::class);
            $this->expectExceptionMessage('Access not allowed for this group.');
        }
        if ($update) {
            $this->assertFalse(mod_vpl_submission_CE::update($vpl, $student->id, 999999, $files));
            return;
        }
        $submission = new mod_vpl_submission($vpl, $userecord ? $record : $submissionid, true);
        $this->assertEquals($submissionid, $submission->get_instance()->id);
        $this->assertSame($files, $submission->get_submitted_files());
    }

    /**
     * Exercise group restrictions and each override with both constructor inputs.
     *
     * @return array
     */
    public static function separate_groups_access_provider(): array {
        $scenarios = [
            'different groups' => [[1], [0], false, false, false],
            'teacher without a group' => [[], [0], false, false, false],
            'student without a group' => [[0], [], false, false, false],
            'neither user in a group' => [[], [], false, false, false],
            'shared group' => [[0], [0], false, false, true],
            'overlapping groups' => [[0, 1], [1, 2], false, false, true],
            'access all groups capability' => [[1], [0], true, false, true],
            'manage capability' => [[1], [0], false, true, true],
            'access all groups without membership' => [[], [], true, false, true],
            'manage without membership' => [[], [], false, true, true],
        ];
        $cases = [];
        foreach ($scenarios as $name => $arguments) {
            $cases[$name . ' by ID'] = array_merge($arguments, [false]);
            $cases[$name . ' by record'] = array_merge($arguments, [true]);
            $cases[$name . ' live update'] = array_merge($arguments, [false, true]);
        }
        return $cases;
    }

    /**
     * Bulk group selection and similarity processing respect the grader's group access.
     *
     * @covers \mod_vpl::get_groups_in_current_grouping
     * @covers \mod_vpl\similarity\preprocess::activity
     * @covers \mod_vpl_submission::__construct
     */
    public function test_group_work_bulk_operations_respect_separate_groups(): void {
        global $DB;
        $this->setAdminUser();
        $instance = $this->getDataGenerator()->create_module('vpl', [
            'course' => $this->course->id,
            'groupmode' => SEPARATEGROUPS,
            'groupingid' => $this->groupings[0]->id,
            'worktype' => 1,
        ]);
        $vpl = new \mod_vpl($instance->cmid);
        $teacher = $this->teachers[0];
        $roleid = $DB->get_field('role', 'id', ['shortname' => 'teacher'], MUST_EXIST);
        $contextid = $vpl->get_context()->id;
        assign_capability('moodle/site:accessallgroups', CAP_PREVENT, $roleid, $contextid, true);
        assign_capability(VPL_MANAGE_CAPABILITY, CAP_PREVENT, $roleid, $contextid, true);
        $this->assertTrue(groups_add_member($this->groups[0]->id, $teacher->id));
        $this->assertTrue($vpl->is_group_activity());
        $this->assertTrue($vpl->is_separate_group());

        $submissionids = [];
        foreach ([$this->students[0], $this->students[1]] as $student) {
            $this->setUser($student);
            $files = ['main.c' => "int main(void) {\n int x = 1;\n int y = x + 2;\n return y;\n}\n"];
            $error = '';
            $submissionid = $vpl->add_submission($student->id, $files, '', $error);
            $this->assertNotFalse($submissionid, $error);
            $submissionids[] = $submissionid;
        }
        $progress = $this->createMock(\mod_vpl\util\progress_bar::class);

        $this->setUser($teacher);
        $this->assertFalse($vpl->has_access_all_groups());
        $this->assertEquals([$this->groups[0]->id], array_keys($vpl->get_groups_in_current_grouping()));
        $similar = [];
        preprocess::activity($similar, $vpl, [], true, false, $progress);
        $this->assertCount(1, $similar);
        $this->assertEquals($this->students[0]->id, $similar[0]->get_userid());

        $this->assertTrue(groups_remove_member($this->groups[0]->id, $teacher->id));
        $this->assertSame([], $vpl->get_groups_in_current_grouping());
        $similar = [];
        preprocess::activity($similar, $vpl, [], true, false, $progress);
        $this->assertSame([], $similar);

        $this->setAdminUser();
        $this->assertEqualsCanonicalizing(
            [$this->groups[0]->id, $this->groups[1]->id],
            array_keys($vpl->get_groups_in_current_grouping())
        );
        preprocess::activity($similar, $vpl, [], true, false, $progress);
        $this->assertEqualsCanonicalizing(
            [$this->students[0]->id, $this->students[1]->id],
            array_map(static fn($file) => $file->get_userid(), $similar)
        );

        $otherteacher = $this->teachers[1];
        $student = $this->students[0];
        $this->assertTrue(groups_add_member($this->groups[0]->id, $teacher->id));
        $this->assertTrue(groups_add_member($this->groups[1]->id, $otherteacher->id));
        $this->assertTrue(groups_remove_member($this->groups[0]->id, $student->id));
        $this->assertTrue(groups_add_member($this->groups[1]->id, $student->id));

        $this->setUser($teacher);
        $submission = new mod_vpl_submission($vpl, $submissionids[0], true);
        $this->assertEquals($this->groups[0]->id, $submission->get_instance()->groupid);

        $this->setUser($otherteacher);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage('Access not allowed for this group.');
        new mod_vpl_submission($vpl, $submission->get_instance(), true);
    }

    /**
     * Evaluation results and automatic grading cannot replace a newer manual grade.
     *
     * @covers \mod_vpl_submission::savece
     * @covers \mod_vpl_submission::set_grade
     */
    public function test_stale_evaluation_preserves_manual_grade(): void {
        global $DB;
        $student = $this->students[0];
        $teacher = $this->editingteachers[0];
        $record = $this->vplonefile->last_user_submission($student->id);
        $expectedevaluations = $record->nevaluations + 1;
        $evaluation = new mod_vpl_submission_CE($this->vplonefile, $record);

        $this->setUser($teacher);
        $manual = new mod_vpl_submission($this->vplonefile, $record->id);
        $this->assertTrue($manual->set_grade((object) ['grade' => 5, 'comments' => 'Manual feedback']));

        $this->setUser($student);
        $evaluation->savece(['compilation' => '', 'execution' => 'Evaluation result', 'executed' => 1]);
        $this->assertFalse($evaluation->set_grade((object) ['grade' => 1, 'comments' => 'Automatic feedback'], true));

        $saved = $DB->get_record(VPL_SUBMISSIONS, ['id' => $record->id], '*', MUST_EXIST);
        $this->assertEquals($expectedevaluations, $saved->nevaluations);
        $this->assertEquals($teacher->id, $saved->grader);
        $this->assertEquals($manual->get_instance()->dategraded, $saved->dategraded);
        $this->assertEquals(5, $saved->grade);
        $this->assertSame('Manual feedback', $evaluation->get_grade_comments());
    }

    /**
     * Teacher-owned evaluation jobs save results to the student's submission.
     *
     * @covers \mod_vpl_submission_CE::retrieveresult
     */
    public function test_teacher_evaluation_saves_student_automatic_grade(): void {
        global $DB;
        $student = $this->students[0];
        $teacher = $this->editingteachers[0];
        $vplid = $this->vplonefile->get_instance()->id;
        $DB->set_field(VPL, 'automaticgrading', 1, ['id' => $vplid]);
        \mod_vpl::reset_db_cache();
        $vpl = new \mod_vpl($this->vplonefile->get_course_module()->id);
        $studentsubmission = $vpl->last_user_submission($student->id);

        $this->setUser($teacher);
        $files = ['a.c' => "int main(){\nprintf(\"Teacher\");\n}"];
        $error = '';
        $teachersubmissionid = $vpl->add_submission($teacher->id, $files, '', $error);
        $this->assertNotFalse($teachersubmissionid, $error);
        $teachersubmission = $DB->get_record(VPL_SUBMISSIONS, ['id' => $teachersubmissionid], '*', MUST_EXIST);

        $processid = \vpl_running_processes::set((object) [
            'userid' => $teacher->id,
            'vpl' => $vplid,
            'type' => mod_vpl_submission_CE::TEVALUATE,
            'server' => 'https://jail.example.invalid',
            'time_limit' => time() + 60,
            'adminticket' => 'teacher-evaluation',
            'submissionid' => $studentsubmission->id,
        ]);

        $wrongsubmission = new class ($vpl, $teachersubmission) extends mod_vpl_submission_CE {
            /**
             * Overrides jailreaction to prevent contacting the jail server.
             * @param string $action The action being performed.
             * @param object|false $processinfo Information about the process.
             */
            public function jailreaction($action, $processinfo = false) {
                throw new \coding_exception('The jail server must not be contacted for another submission.');
            }
        };
        try {
            $wrongsubmission->retrieveresult($processid);
            $this->fail('Expected a submission mismatch exception.');
        } catch (\moodle_exception $e) {
            $this->assertStringContainsString('different submission', $e->getMessage());
        }
        $unchangedteacher = $DB->get_record(
            VPL_SUBMISSIONS,
            ['id' => $teachersubmissionid],
            '*',
            MUST_EXIST
        );
        $this->assertEquals(0, $unchangedteacher->dategraded);
        $this->assertNull($unchangedteacher->grade);

        $submission = new class ($vpl, $studentsubmission) extends mod_vpl_submission_CE {
            /**
             * Overrides jailreaction to provide a predefined result.
             * @param string $action The action being performed.
             * @param object|false $processinfo Information about the process.
             */
            public function jailreaction($action, $processinfo = false) {
                return [
                    'interactive' => 0,
                    'compilation' => '',
                    'executed' => 1,
                    'execution' => "Grade :=>> 8\nComment :=>> Automatic feedback\n",
                ];
            }
        };
        $result = $submission->retrieveresult($processid);

        $savedstudent = $DB->get_record(VPL_SUBMISSIONS, ['id' => $studentsubmission->id], '*', MUST_EXIST);
        $expectedgrade = get_string('proposedgrade', VPL, $submission->get_grade_core('8'));
        $this->assertSame($expectedgrade, $result->grade);
        $this->assertEquals(0, $savedstudent->grader);
        $this->assertEquals(8, $savedstudent->grade);
        $this->assertEquals(8, $submission->get_gradebook_grade()->grade);
        $this->assertSame('Automatic feedback', trim($submission->get_grade_comments()));
    }

    /**
     * Method to test mod_vpl_submission::remove_grade_reduction in title
     * @covers \mod_vpl_submission::remove_grade_reduction
     */
    public function test_remove_grade_reduction(): void {
        $this->assertEquals('Example no match', mod_vpl_submission::remove_grade_reduction('Example no match'));
        $this->assertEquals('Other no match', mod_vpl_submission::remove_grade_reduction('Other no match'));
        $this->assertEquals('-', mod_vpl_submission::remove_grade_reduction('-'));
        $this->assertEquals('- Title with no grade  ', mod_vpl_submission::remove_grade_reduction('- Title with no grade  '));
        $this->assertEquals('- Title with grade ', mod_vpl_submission::remove_grade_reduction('- Title with grade (-4)'));
        $this->assertEquals('- Title with grade ', mod_vpl_submission::remove_grade_reduction('- Title with grade ( -4 )'));
        $this->assertEquals('- Title with grade', mod_vpl_submission::remove_grade_reduction('- Title with grade( - 4 )'));
        $this->assertEquals('- Title with grade', mod_vpl_submission::remove_grade_reduction('- Title with grade( - 4.0 )'));
        $this->assertEquals('- Title with grade', mod_vpl_submission::remove_grade_reduction('- Title with grade(-.0010)'));
    }
    /**
     * Method to test mod_vpl_submission_CE::adaptbinaryfiles
     * @covers \mod_vpl_submission_CE::adaptbinaryfiles
     */
    public function test_adaptbinaryfiles(): void {
        $data = new \stdClass();
        $data->filestodelete = [];
        $files = [];
        mod_vpl_submission_CE::adaptbinaryfiles($data, $files);
        $this->assertCount(0, $files);
        $this->assertCount(0, $data->filestodelete);
        $this->assertCount(0, $data->files);
        $this->assertCount(0, $data->fileencoding);

        $data = new \stdClass();
        $data->filestodelete = [];
        $files = ['a.c' => 'a', 'b.c' => 'b'];
        mod_vpl_submission_CE::adaptbinaryfiles($data, $files);
        $this->assertCount(2, $files);
        $this->assertEquals('', $files['a.c']);
        $this->assertEquals('', $files['b.c']);
        $this->assertCount(0, $data->filestodelete);
        $this->assertCount(2, $data->files);
        $this->assertEquals('a', $data->files['a.c']);
        $this->assertEquals('b', $data->files['b.c']);
        $this->assertCount(2, $data->files);
        $this->assertEquals('a', $data->files['a.c']);
        $this->assertEquals('b', $data->files['b.c']);
        $this->assertCount(2, $data->fileencoding);
        $this->assertEquals(0, $data->fileencoding['a.c']);
        $this->assertEquals(0, $data->fileencoding['b.c']);

        $data = new \stdClass();
        $data->filestodelete = ['algo' => 1];
        $files = ['a.c' => 'a', 'a.jpg' => 'b'];
        mod_vpl_submission_CE::adaptbinaryfiles($data, $files);
        $this->assertCount(2, $files);
        $this->assertEquals('', $files['a.c']);
        $this->assertEquals('', $files['a.jpg']);
        $this->assertCount(2, $data->filestodelete);
        $this->assertEquals(1, $data->filestodelete['algo']);
        $this->assertEquals(1, $data->filestodelete['a.jpg.b64']);
        $this->assertCount(2, $data->files);
        $this->assertEquals('a', $data->files['a.c']);
        $this->assertEquals(base64_encode('b'), $data->files['a.jpg.b64']);
        $this->assertCount(2, $data->fileencoding);
        $this->assertEquals(0, $data->fileencoding['a.c']);
        $this->assertEquals(1, $data->fileencoding['a.jpg.b64']);
    }

    /**
     * Method to test programming language detection.
     * @covers \mod_vpl_submission_CE::get_pln
     */
    public function test_get_pln(): void {
        $this->assertEquals('c', mod_vpl_submission_CE::get_pln(['main.c']));
        $this->assertEquals('make', mod_vpl_submission_CE::get_pln(['Makefile']));
        $this->assertEquals('default', mod_vpl_submission_CE::get_pln(['README']));
    }

    /**
     * Method to test script selection.
     * @covers \mod_vpl_submission_CE::get_script
     */
    public function test_get_script(): void {
        $data = new \stdClass();
        $script = mod_vpl_submission_CE::get_script('run', 'php', $data);
        $this->assertStringContainsString('-f %q "$@"', $script);

        $script = mod_vpl_submission_CE::get_script('run', 'unknown', $data);
        $this->assertNotEmpty($script);

        $this->expectException(\coding_exception::class);
        mod_vpl_submission_CE::get_script('invalid', 'php', $data);
    }

    /**
     * Method to test script collection for each execution type.
     * @covers \mod_vpl_submission_CE::get_scripts
     */
    public function test_get_scripts(): void {
        $data = (object) [
            'pln' => 'php',
            'type' => mod_vpl_submission_CE::TRUN,
        ];
        $scripts = mod_vpl_submission_CE::get_scripts($this->vpldefault, $data);
        $this->assertArrayHasKey('vpl_run.sh', $scripts);
        $this->assertArrayNotHasKey('vpl_debug.sh', $scripts);

        $data->type = mod_vpl_submission_CE::TDEBUG;
        $scripts = mod_vpl_submission_CE::get_scripts($this->vpldefault, $data);
        $this->assertArrayHasKey('vpl_debug.sh', $scripts);

        $data->type = mod_vpl_submission_CE::TEVALUATE;
        $scripts = mod_vpl_submission_CE::get_scripts($this->vpldefault, $data);
        $this->assertArrayHasKey('vpl_evaluate.sh', $scripts);
        $this->assertArrayHasKey('vpl_evaluate.cpp', $scripts);

        $data->type = mod_vpl_submission_CE::TTESTEVALUATE;
        $scripts = mod_vpl_submission_CE::get_scripts($this->vpldefault, $data);
        $this->assertArrayHasKey('vpl_test_evaluate.sh', $scripts);

        $this->setUser($this->editingteachers[0]);
        $data->pln = 'all';
        $data->type = mod_vpl_submission_CE::TRUN;
        $scripts = mod_vpl_submission_CE::get_scripts($this->vpldefault, $data);
        $this->assertArrayHasKey('php_run.sh', $scripts);
    }

    /**
     * Method to test execution base data collection.
     * @covers \mod_vpl_submission_CE::prepare_execution_base
     */
    public function test_prepare_execution_base(): void {
        $data = mod_vpl_submission_CE::prepare_execution_base(
            $this->vplonefile,
            mod_vpl_submission_CE::TRUN
        );

        $this->assertEquals($this->vplonefile->get_instance()->id, $data->activityid);
        $this->assertEquals(mod_vpl_submission_CE::TRUN, $data->type);
        $this->assertArrayHasKey('vpl_run.sh', $data->files);
        $this->assertArrayNotHasKey('vpl_debug.sh', $data->files);
    }

    /**
     * Tests that execution preparation rejects internal files and directory contents.
     * @covers \mod_vpl_submission_CE::prepare_execution_submission
     * @covers \mod_vpl_submission_CE::is_internal_file
     */
    public function test_prepare_execution_submission_rejects_internal_files(): void {
        $submissionrecord = $this->vplonefile->last_user_submission($this->students[0]->id);
        $submission = new mod_vpl_submission_CE($this->vplonefile, $submissionrecord);
        $source = "int main(){return 0;}\n";
        $internalfiles = [
            '.vpl_internal.py' => 'print("internal")',
            '.vpl_directory/main.py' => 'print("internal directory")',
        ];
        $submission->get_submitted_fgm()->addallfiles(['a.c' => $source] + $internalfiles);
        $data = (object) [
            'files' => [],
            'maxmemory' => 1024,
            'type' => mod_vpl_submission_CE::TRUN,
        ];

        $data = $submission->prepare_execution_submission($data);

        $this->assertSame(['a.c' => $source], $data->files);
        $this->assertSame(['a.c'], $data->submittedlist);
        $this->assertEqualsCanonicalizing(array_keys($internalfiles), $data->removedsubmittedlist);
        $this->assertSame('c', $data->pln);
    }

    /**
     * Method to test submission data preparation.
     * @covers \mod_vpl_submission_CE::prepare_execution_submission
     */
    public function test_prepare_execution_submission(): void {
        $submissionrecord = $this->vplonefile->last_user_submission($this->students[0]->id);
        $submission = new mod_vpl_submission_CE($this->vplonefile, $submissionrecord);
        $data = (object) [
            'files' => [],
            'maxmemory' => 1024,
            'type' => mod_vpl_submission_CE::TRUN,
        ];

        $data = $submission->prepare_execution_submission($data);

        $this->assertEquals('c', $data->pln);
        $this->assertEquals(['a.c'], $data->submittedlist);
        $this->assertSame([], $data->removedsubmittedlist);
        $this->assertEquals("int main(){\nprintf(\"Hola\");\n}", $data->files['a.c']);
        $this->assertEquals($this->students[0]->id, $data->userid);
    }

    /**
     * Method to test that submitted files never replace VPL system files or teacher's scripts.
     * @covers \mod_vpl_submission_CE::prepare_execution
     * @covers \mod_vpl_submission_CE::get_premade_scripts
     * @covers \mod_vpl_submission_CE::prepare_execution_submission
     */
    public function test_submitted_files_do_not_replace_system_files(): void {
        $this->setUser($this->editingteachers[0]);
        $vpl = $this->create_instance([
            'name' => 'Protected scripts',
            'maxfiles' => 20,
            'maxfilesize' => 100000,
            'duedate' => time() + 3600,
        ]);
        $teacherrun = "#!/bin/bash\necho TEACHER_RUN\n";
        $vpl->get_execution_fgm()->addallfiles(['vpl_run.sh' => $teacherrun]);

        $evil = "#!/bin/bash\necho STUDENT_EVIL\n";
        $systemfiles = [
            'vpl_run.sh', 'vpl_debug.sh', 'vpl_evaluate.sh', 'vpl_test_evaluate.sh',
            'vpl_evaluate.cases', 'vpl_evaluate.cpp', 'pre_vpl_run.sh', 'vpl_environment.sh',
            'common_script.sh',
            'default_evaluate_textingui.sh', '.vpl_localenvironment.sh', '.vpl_removed_subfiles_notification',
        ];
        $files = ['main.c' => "int main(){return 0;}\n"];
        foreach ($systemfiles as $name) {
            $files[$name] = $evil;
        }
        $this->setUser($this->students[0]);
        $error = '';
        $id = $vpl->add_submission($this->students[0]->id, $files, '', $error);
        $this->assertNotEmpty($id, $error);
        $record = $vpl->last_user_submission($this->students[0]->id);

        $types = [
            mod_vpl_submission_CE::TRUN,
            mod_vpl_submission_CE::TDEBUG,
            mod_vpl_submission_CE::TEVALUATE,
        ];
        foreach ($types as $type) {
            $submission = new mod_vpl_submission_CE($vpl, $record);
            $data = $submission->prepare_execution($type);
            foreach ($systemfiles as $name) {
                if (isset($data->files[$name])) {
                    $this->assertStringNotContainsString(
                        'STUDENT_EVIL',
                        $data->files[$name],
                        "Type $type: submitted $name replaced a system file"
                    );
                }
            }
            $this->assertNotContains('vpl_run.sh', $data->submittedlist);
            $this->assertEquals(['main.c'], array_values($data->submittedlist));
            $this->assertArrayHasKey('main.c', $data->files);
            // Teacher's script is kept (concatenated to the default one when based-on, otherwise as is).
            $this->assertStringContainsString('TEACHER_RUN', $data->files['vpl_run.sh']);
            // System files always generated.
            $this->assertArrayHasKey('vpl_environment.sh', $data->files);
            $this->assertArrayHasKey('common_script.sh', $data->files);
            $this->assertStringContainsString('VPL_SUBFILE0', $data->files['vpl_environment.sh']);
            $this->assertStringContainsString(
                vpl_bash_export('VPL_REMOVED_SUBFILES', implode("\n", $systemfiles) . "\n"),
                $data->files['vpl_environment.sh']
            );
            $this->assertArrayNotHasKey('.vpl_removed_subfiles_notification', $data->files);
            $this->assertFalse(isset($data->removedsubmittedlist));
            if ($type >= mod_vpl_submission_CE::TEVALUATE) {
                $this->assertArrayHasKey('vpl_evaluate.sh', $data->files);
                $this->assertArrayHasKey('vpl_evaluate.cpp', $data->files);
            }
            if ($type == mod_vpl_submission_CE::TDEBUG) {
                $this->assertArrayHasKey('vpl_debug.sh', $data->files);
            }
        }

        // Without teacher's script the default VPL one must be used.
        $vpl2 = $this->create_instance([
            'name' => 'Protected default scripts',
            'maxfiles' => 20,
            'maxfilesize' => 100000,
            'duedate' => time() + 3600,
        ]);
        $this->setUser($this->students[0]);
        $id = $vpl2->add_submission($this->students[0]->id, $files, '', $error);
        $this->assertNotEmpty($id, $error);
        $record = $vpl2->last_user_submission($this->students[0]->id);
        $submission = new mod_vpl_submission_CE($vpl2, $record);
        $data = $submission->prepare_execution(mod_vpl_submission_CE::TEVALUATE);
        foreach ($systemfiles as $name) {
            if (isset($data->files[$name])) {
                $this->assertStringNotContainsString('STUDENT_EVIL', $data->files[$name], "Submitted $name used");
            }
        }
        $this->assertNotEmpty($data->files['vpl_run.sh']);
        $this->assertNotEmpty($data->files['vpl_evaluate.sh']);
        $this->assertEquals(['main.c'], array_values($data->submittedlist));
    }

    /**
     * Method to test evaluation test preparation.
     * @covers \mod_vpl_submission_CE::prepare_execution_evaluation_tests
     */
    public function test_prepare_execution_evaluation_tests(): void {
        $this->vplonefile->get_execution_fgm()->addallfiles([
            'vpl_evaluation_tests/case/a.c' => 'int main() {}',
        ]);
        $data = (object) [
            'activityid' => $this->vplonefile->get_instance()->id,
            'files' => [],
        ];

        $data = mod_vpl_submission_CE::prepare_execution_evaluation_tests($data);

        $this->assertEquals('c', $data->pln);
        $this->assertSame([], $data->submittedlist);
        $localenvfile = 'vpl_evaluation_tests/case/.vpl_localenvironment.sh';
        $this->assertArrayHasKey(
            $localenvfile,
            $data->files
        );
        $this->assertStringContainsString('VPL_SUBFILE0', $data->files[$localenvfile]);
    }

    /**
     * Method to test run mode selection.
     * @covers \mod_vpl_submission_CE::get_run_mode
     */
    public function test_get_run_mode(): void {
        $data = (object) [
            'files' => [],
        ];
        foreach (['2', '3', '4', '5'] as $mode) {
            $data->run_mode = $mode;
            $this->assertSame($mode, mod_vpl_submission_CE::get_run_mode($data));
        }

        $data->run_mode = '6';
        $data->files = [
            'teacher.sh' => mod_vpl_submission_CE::RUN_GUI_MODE_MARK,
            'main.py' => mod_vpl_submission_CE::RUN_TEXT_MODE_MARK,
        ];
        $data->submittedlist = ['main.py'];
        $this->assertSame('3', mod_vpl_submission_CE::get_run_mode($data));

        $data->files = [
            'first.py' => mod_vpl_submission_CE::RUN_TEXT_MODE_MARK,
            'second.py' => mod_vpl_submission_CE::RUN_TEXTINGUI_MODE_MARK,
        ];
        $data->submittedlist = ['second.py', 'first.py', 'missing.py'];
        $this->assertSame('5', mod_vpl_submission_CE::get_run_mode($data));

        $data->pln = 'all';
        $data->run_mode = '5';
        $this->assertSame('0', mod_vpl_submission_CE::get_run_mode($data));

        $data->pln = null;
        $data->run_mode = '6';
        $data->files = [
            'late.py' => str_repeat('x', 2 * 1024) . mod_vpl_submission_CE::RUN_GUI_MODE_MARK,
        ];
        $this->assertSame('0', mod_vpl_submission_CE::get_run_mode($data));
    }

    /**
     * Method to test environment variable generation.
     * @covers \mod_vpl_submission_CE::get_environment_variables
     */
    public function test_get_environment_variables(): void {
        $data = (object) [
            'type' => mod_vpl_submission_CE::TRUN,
            'userid' => $this->students[0]->id,
            'groupid' => 0,
            'run_mode' => '5',
            'files' => [],
        ];
        $variables = mod_vpl_submission_CE::get_environment_variables($this->vplonefile, $data);

        $this->assertEquals('5', $variables['VPL_RUN_MODE']);
        $this->assertArrayHasKey('VPL_COMPILATIONFAILED', $variables);
        $this->assertSame('', $variables['VPL_REMOVED_SUBFILES']);
        $this->assertSame(
            get_string('VPL_STR_REMOVED_SUBMITTED_FILES', VPL),
            $variables['VPL_STR_REMOVED_SUBMITTED_FILES']
        );

        $data->removedsubmittedlist = ['vpl_run.sh', 'common_script.sh'];
        $variables = mod_vpl_submission_CE::get_environment_variables($this->vplonefile, $data);
        $this->assertSame("vpl_run.sh\ncommon_script.sh\n", $variables['VPL_REMOVED_SUBFILES']);
    }

    /**
     * Verify the user ID is always exported and the name and email follow the site policy.
     *
     * @param ?string $policy Site policy, or null for an unset policy.
     * @param int $optin Activity opt-in.
     * @param bool $expected Whether name and email should be exported.
     * @dataProvider jail_userinfo_policy_provider
     * @covers \mod_vpl_submission_CE::get_environment_variables
     * @covers \mod_vpl_submission_CE::prepare_execution_info
     */
    public function test_jail_userinfo_policy(?string $policy, int $optin, bool $expected): void {
        if ($policy === null) {
            unset_config('jail_userinfo_policy', 'mod_vpl');
        } else {
            set_config('jail_userinfo_policy', $policy, 'mod_vpl');
        }
        $this->vplonefile->get_instance()->senduserinfo = $optin;
        $this->assertTrue($this->vplonefile->update());
        $user = $this->students[0];
        $submissionrecord = $this->vplonefile->last_user_submission($user->id);
        $submission = new mod_vpl_submission_CE($this->vplonefile, $submissionrecord);
        $data = $submission->prepare_execution(mod_vpl_submission_CE::TRUN);
        $params = json_decode(\vpl_jailserver_manager::jsonrpc_encode('request', $data), true)['params'];
        $this->assertEquals($user->id, $params['userid']);
        $environment = $params['files']['vpl_environment.sh'];
        $this->assertStringContainsString(vpl_bash_export('MOODLE_USER_ID', $data->userid), $environment);
        $userinfo = [
            'MOODLE_USER_NAME' => $this->vplonefile->fullname($user, false),
            'MOODLE_USER_EMAIL' => $user->email,
        ];
        foreach ($userinfo as $name => $value) {
            if ($expected) {
                $this->assertStringContainsString(vpl_bash_export($name, $value), $environment);
            } else {
                $this->assertStringNotContainsString($name . '=', $environment);
            }
        }
    }

    /**
     * Provide the site policy and activity opt-in combinations.
     *
     * @return array
     */
    public static function jail_userinfo_policy_provider(): array {
        return [
            'unset is private' => [null, 1, false],
            'unknown is private' => ['unknown', 1, false],
            'never overrides opt-in' => [VPL_JAIL_USERINFO_NEVER, 1, false],
            'teacher without opt-in' => [VPL_JAIL_USERINFO_TEACHER, 0, false],
            'teacher opted in' => [VPL_JAIL_USERINFO_TEACHER, 1, true],
            'always overrides opt-out' => [VPL_JAIL_USERINFO_ALWAYS, 0, true],
        ];
    }

    /**
     * Method to test environment and script file preparation.
     * @covers \mod_vpl_submission_CE::prepare_execution_info
     */
    public function test_prepare_execution_info(): void {
        $data = (object) [
            'activityid' => $this->vplonefile->get_instance()->id,
            'type' => mod_vpl_submission_CE::TRUN,
            'pln' => 'php',
            'files' => [
                'vpl_run.sh' => 'echo custom',
            ],
            'filestodelete' => [],
            'submittedlist' => ['main.php'],
            'removedsubmittedlist' => ['vpl_run.sh', 'common_script.sh'],
            'run_mode' => '1',
            'evaluator' => '',
        ];

        $data = mod_vpl_submission_CE::prepare_execution_info($data);

        $this->assertStringStartsWith("#!/bin/bash\n", $data->files['vpl_run.sh']);
        $this->assertArrayHasKey('vpl_environment.sh', $data->files);
        $this->assertArrayHasKey('common_script.sh', $data->files);
        $this->assertStringContainsString('VPL_SUBFILE0', $data->files['vpl_environment.sh']);
        $this->assertStringContainsString(
            vpl_bash_export('VPL_REMOVED_SUBFILES', "vpl_run.sh\ncommon_script.sh\n"),
            $data->files['vpl_environment.sh']
        );
        $this->assertFalse(isset($data->removedsubmittedlist));
    }

    /**
     * Method to test submitted file environment exports.
     * @covers \mod_vpl_submission_CE::get_bash_export_for_subfiles
     */
    public function test_get_bash_export_for_subfiles(): void {
        $content = mod_vpl_submission_CE::get_bash_export_for_subfiles(['main.c', 'helper.h']);

        $this->assertStringContainsString("export VPL_SUBFILE0='main.c'\n", $content);
        $this->assertStringContainsString("export VPL_SUBFILE1='helper.h'\n", $content);
        $this->assertStringContainsString("export VPL_SUBFILES='main.c\nhelper.h\n'\n", $content);
        $this->assertStringContainsString("export VPL_SUBFILES_ARRAY=( 'main.c' 'helper.h' )\n", $content);

        $content = mod_vpl_submission_CE::get_bash_export_for_subfiles([
            'folder with spaces/main.c',
            "student's helper.h",
            'literal[1]*.c',
        ]);
        $this->assertStringContainsString(
            "export VPL_SUBFILES_ARRAY=( 'folder with spaces/main.c' 'student'\\''s helper.h' 'literal[1]*.c' )\n",
            $content
        );

        $content = mod_vpl_submission_CE::get_bash_export_for_subfiles([]);
        $this->assertStringContainsString("export VPL_SUBFILES_ARRAY=( )\n", $content);
    }

    /**
     * Method to test complete execution data preparation.
     * @covers \mod_vpl_submission_CE::prepare_execution
     */
    public function test_prepare_execution(): void {
        $submissionrecord = $this->vplonefile->last_user_submission($this->students[0]->id);
        $submission = new mod_vpl_submission_CE($this->vplonefile, $submissionrecord);
        $data = $submission->prepare_execution(mod_vpl_submission_CE::TRUN);

        $this->assertEquals('c', $data->pln);
        $this->assertArrayHasKey('vpl_environment.sh', $data->files);
        $this->assertArrayHasKey('common_script.sh', $data->files);
    }

    /**
     * Method to test action logging.
     * @covers \mod_vpl_submission_CE::log_action
     */
    public function test_log_action(): void {
        global $CFG;

        \vpl_jailserver_manager::generate_jsonrpcid();
        $id = \vpl_jailserver_manager::get_jsonrpcid();
        $filename = $CFG->dataroot . "/temp/vpl_test_{$id}_log.json";
        mod_vpl_submission_CE::log_action('test', 'request', ['result' => 'ok']);

        $this->assertFileExists($filename);
        $this->assertStringContainsString('request', file_get_contents($filename));
        $this->assertStringContainsString('"result":"ok"', file_get_contents($filename));
        unlink($filename);
    }

    /**
     * Method to test no-process guards.
     * @covers \mod_vpl_submission_CE::jailreaction
     * @covers \mod_vpl_submission_CE::update
     * @covers \mod_vpl_submission_CE::cancelprocess
     */
    public function test_no_process_guards(): void {
        $submissionrecord = $this->vplonefile->last_user_submission($this->students[0]->id);
        $submission = new mod_vpl_submission_CE($this->vplonefile, $submissionrecord);

        $this->assertNull($submission->jailreaction('running'));
        $this->assertFalse(mod_vpl_submission_CE::update(
            $this->vplonefile,
            $this->students[0]->id,
            999999,
            ['main.c' => 'code']
        ));
        $submission->cancelprocess();
        $this->assertTrue(true);
    }

    /**
     * Group members own their tasks even when another member submitted the shared files.
     *
     * @covers \mod_vpl_submission_CE::run
     * @covers \mod_vpl_submission_CE::retrieveresult
     * @covers \mod_vpl_submission_CE::cancelprocess
     */
    public function test_group_work_processes_are_owned_by_the_running_user(): void {
        $submitter = $this->students[0];
        $teammate = $this->students[2];
        $submissionrecord = $this->vplteamwork->last_user_submission($teammate->id);
        $this->assertNotFalse($submissionrecord);
        $this->assertEquals($submitter->id, $submissionrecord->userid);
        $this->assertEquals($this->groups[0]->id, $submissionrecord->groupid);

        $this->setUser($teammate);
        $submission = new testable_submission_ce($this->vplteamwork, $submissionrecord);
        $response = $submission->run(mod_vpl_submission_CE::TRUN);
        $process = \vpl_running_processes::get_by_id(
            $this->vplteamwork->get_instance()->id,
            $teammate->id,
            $response->processid
        );
        $this->assertNotFalse($process);
        $this->assertEquals($teammate->id, $process->userid);
        $this->assertEquals($submissionrecord->id, $process->submissionid);
        $this->assertEquals(
            $process,
            \vpl_running_processes::get_by_submission_id(
                $this->vplteamwork->get_instance()->id,
                $teammate->id,
                $submissionrecord->id
            )
        );
        $this->assertFalse(\vpl_running_processes::get_by_submission_id(
            $this->vplteamwork->get_instance()->id,
            $submitter->id,
            $submissionrecord->id
        ));

        $submission->retrieveresult($response->processid);
        $this->assertEquals($response->processid, $submission->reactionprocess->id);

        $this->setUser($submitter);
        $submittersubmission = new testable_submission_ce($this->vplteamwork, $submissionrecord);
        $submitterresponse = $submittersubmission->run(mod_vpl_submission_CE::TRUN);
        $this->assertNotFalse(\vpl_running_processes::get_by_id(
            $this->vplteamwork->get_instance()->id,
            $submitter->id,
            $submitterresponse->processid
        ));

        $this->setUser($teammate);
        $submission->cancelprocess($response->processid);
        $this->assertFalse(\vpl_running_processes::get_by_id(
            $this->vplteamwork->get_instance()->id,
            $teammate->id,
            $response->processid
        ));
        $this->assertNotFalse(\vpl_running_processes::get_by_id(
            $this->vplteamwork->get_instance()->id,
            $submitter->id,
            $submitterresponse->processid
        ));
    }

    /**
     * Evaluation tickets must never accept live file updates.
     *
     * @covers \mod_vpl_submission_CE::update
     */
    public function test_evaluation_update_is_rejected(): void {
        $student = $this->students[0];
        $this->setUser($student);
        foreach ([mod_vpl_submission_CE::TEVALUATE, mod_vpl_submission_CE::TTESTEVALUATE] as $type) {
            $process = (object) [
                'userid' => $student->id,
                'vpl' => $this->vplonefile->get_instance()->id,
                'type' => $type,
                'submissionid' => 0,
                'server' => 'http://unused.invalid',
                'adminticket' => 'evaluation-test-' . $type,
                'time_limit' => time() + 60,
            ];
            $processid = \vpl_running_processes::set($process);
            $this->assertFalse(mod_vpl_submission_CE::update(
                $this->vplonefile,
                $student->id,
                $processid,
                ['main.c' => 'changed']
            ));
        }
    }

    /**
     * Method to test mod_vpl_submission::find_proposedgrade in evaluation
     * @covers \mod_vpl_submission::find_proposedgrade
     */
    public function test_find_proposedgrade(): void {
        $text = '';
        $expected = '';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));

        $text = 'Grade :=>> value ';
        $expected = 'value';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));

        $text = "noGrade :=>> bad\nGrade :=>> value\nGrade :=>> correct \n Grade :=>> incorrect";
        $expected = 'correct';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));

        $text = "noGrade :=>> bad\r\nGrade :=>> value\r\nGrade :=>> correct \r\n Grade :=>> incorrect";
        $expected = 'correct';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));

        $text = "noGrade :=>> bad\nGrade :=>> 4.86\ngrade :=>> correct \nGrade  :=>> incorrect";
        $expected = '4.86';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));

        $text = "noGrade :=>> bad\r\nGrade :=>> 4.86\ngrade :=>> correct \nGrade  :=>> incorrect";
        $expected = '4.86';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedgrade($text));
    }

    /**
     * Method to test mod_vpl_submission::find_proposedcomment in evaluation
     * @covers \mod_vpl_submission::find_proposedcomment
     */
    public function test_find_proposedcomment(): void {
        $text = '';
        $expected = '';
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = 'Comment :=>>Comment in a line';
        $expected = "Comment in a line\n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = 'Comment :=>>--- Comment in a line other staff   ';
        $expected = "--- Comment in a line other staff   \n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "\nComment :=>>--- Comment in a line other staff   \n No usefull thing\n\nGrade :=>> correct ";
        $expected = "--- Comment in a line other staff   \n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "\r\nComment :=>>--- Comment in a line other staff   \r\n No usefull thing\r\n\r\nGrade :=>> correct ";
        $expected = "--- Comment in a line other staff   \n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "<|--\ncomment1\n--|>";
        $expected = "comment1\n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "<|--\ncomment1\n--|>\n<|--\ncomment2\n--|>";
        $expected = "comment1\ncomment2\n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "lkj fsd\n<|--\ncomment1\n--|>\n k \n<|--\ncomment2\n--|>\n\ndh f";
        $expected = "comment1\ncomment2\n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "lkj fsd\n<|--\n comment1 \n--|>\nComment :=>>Comment in a line\n k \n<|--\n comment3 \n--|>\n\ndh f";
        $expected = " comment1 \nComment in a line\n comment3 \n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));

        $text = "l f\r\n<|--\n comment1 \n--|>\r\nComment :=>>Comment in a line\n k
                 \r\n<|--\r\n comment3 \r\n--|>\r\n\r\nd f\r";
        $expected = " comment1 \nComment in a line\n comment3 \n";
        $this->assertEquals($expected, mod_vpl_submission::find_proposedcomment($text));
    }
}
