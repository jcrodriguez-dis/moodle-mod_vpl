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
 * Unit tests for mod_vpl/privacy/provider.
 *
 * @package mod_vpl
 * @copyright  Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author Juan Carlos Rodríguez-del-Pino <jcrodriguez@dis.ulpgc.es>
 */

namespace mod_vpl;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/vpl/lib.php');
require_once($CFG->dirroot . '/mod/vpl/locallib.php');
require_once($CFG->dirroot . '/mod/vpl/tests/classes/base_fixture.php');
require_once($CFG->dirroot . '/mod/vpl/vpl.class.php');
require_once($CFG->dirroot . '/mod/vpl/vpl_submission_CE.class.php');

use core_privacy\local\request\contextlist;
use core_privacy\local\request\contextlist_collection;
use core_privacy\local\request\transform;
use core_privacy\local\request\writer;
use core_privacy\local\request\userlist;
use core_privacy\local\request\approved_contextlist;
use core_privacy\local\request\approved_userlist;
use core_privacy\manager;
use mod_vpl\util\userpreferences;
use mod_vpl\tests\base_fixture;
use mod_vpl\privacy\provider;
use stdClass;
use mod_vpl_submission;
use mod_vpl_submission_CE;

/**
 * Unit tests for \mod_vpl\privacy\provider class.
 *
 * @group mod_vpl
 * @group mod_vpl_privacy_provider
 * @covers \mod_vpl\privacy\provider
 */
final class privacy_provider_test extends base_fixture {
    /**
     * Fixture object of class \mod_vpl\privacy\provider.
     * @var \mod_vpl\privacy\provider
     */
    private $provider;

    /**
     * Fixture object of class mod_vpl_submission_CE.
     * @var mod_vpl_submission_CE
     */
     private $submission1;

    /**
     * Fixture object of class mod_vpl_submission_CE.
     * @var mod_vpl_submission_CE
     */
    private $submission2;

    /**
     * Method to create lib test fixture.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->setupinstances();
        $this->provider = new provider();
        $this->setUser($this->students[2]);
        $res = $this->vplvariations->get_variation($this->students[2]->id);
        if ($res === false) {
            $this->fail();
        }

        $this->setUser($this->editingteachers[0]);
        $files = ['a.c' => "int main(){\nprintf(\"editingteachers\");\n}"];
        $error = '';
        $submissionid = $this->vplonefile->add_submission($this->editingteachers[0]->id, $files, '', $error);
        if ($submissionid == 0 || $error != '') {
            $this->fail($error);
        }

        $gradeinfo = new stdClass();
        $gradeinfo->grade = 5;
        $gradeinfo->comments = '- Well done!';
        $sub = new mod_vpl_submission($this->vplonefile, $submissionid);
        if (! $sub->set_grade($gradeinfo)) {
            $this->fail($error);
        }
        $subrecord = $this->vplteamwork->last_user_submission($this->students[1]->id);
        if ($subrecord === false) {
            $this->fail($error);
        }
        $sub = new mod_vpl_submission($this->vplteamwork, $subrecord);
        if (! $sub->set_grade($gradeinfo)) {
            $this->fail($error);
        }
    }

    /**
     * Clears the writer singlenton afer each test.
     */
    protected function tearDown(): void {
        writer::reset();
        parent::tearDown();
    }

    /**
     * Method to check that the contexts of the VPLs are the same as the ones in the array.
     *
     * @param array $vpls The array of VPLs.
     * @param contextlist $contexts The context list to check.
     * @param string $message The message to show if the test fails.
     */
    protected function check_vpls_contexts(array $vpls, contextlist $contexts, $message) {
        $this->assertEquals(count($vpls), count($contexts));
        foreach ($vpls as $vpl) {
            $found = false;
            foreach ($contexts as $context) {
                if ($vpl->get_course_module()->id == $context->instanceid) {
                    $found = true;
                    break;
                }
            }
            $this->assertTrue($found, $message);
        }
    }

    /**
     * Method to test get_contexts_for_userid.
     */
    public function test_get_contexts_for_userid(): void {
        $users = [$this->students[0], $this->students[1], $this->students[2], $this->editingteachers[0], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [$this->vplonefile, $this->vplteamwork],
            [],
        ];
        for ($i = 0; $i < count($users); $i++) {
            $userid = $users[$i]->id;
            $vpls = $usersvpls[$i];
            $contexts = $this->provider->get_contexts_for_userid($userid);
            $this->assertEquals(count($vpls), $contexts->count(), "User {$users[$i]->username}");
            $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
        }
    }

    /**
     * Test that the privacy manager dispatches VPL user data requests to the provider.
     */
    public function test_manager_dispatches_user_data_requests(): void {
        global $CFG, $DB;

        $this->export_set_up();
        $user = $this->students[4];
        $vplid = $this->vplonefile->get_instance()->id;
        $context = $this->vplonefile->get_context();
        $userdatadir = "{$CFG->dataroot}/vpl_data/{$vplid}/usersdata/{$user->id}";
        $this->assertTrue(is_dir($userdatadir));

        $builder = $this->getMockBuilder(manager::class);
        if (method_exists($builder, 'onlyMethods')) {
            $builder->onlyMethods(['get_component_list']);
        } else {
            $builder->setMethods(['get_component_list']);
        }
        $manager = $builder->getMock();
        $manager->method('get_component_list')->willReturn(['mod_vpl']);

        $contextlistcollection = $manager->get_contexts_for_userid($user->id);
        $contextlist = $contextlistcollection->get_contextlist_for_component('mod_vpl');
        $this->assertNotNull($contextlist);
        $this->assertContains($context->id, array_map('intval', $contextlist->get_contextids()));

        $approved = new approved_contextlist($user, 'mod_vpl', $contextlist->get_contextids());
        $approvedcollection = new contextlist_collection($user->id);
        $approvedcollection->add_contextlist($approved);

        $manager->export_user_data($approvedcollection);
        $data = writer::with_context($context)->get_data([get_string('privacy:submissionpath', 'vpl', 1)]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals('algo', $data->comments);

        $manager->delete_data_for_user($approvedcollection);
        $this->assertSame(0, $DB->count_records('vpl_submissions', ['vpl' => $vplid, 'userid' => $user->id]));
        $this->assertFalse(is_dir($userdatadir));
    }

    /**
     * Method to export setup.
     */
    protected function export_set_up() {
        $this->setUser($this->students[4]);
        $files = ['a.c' => "int main(){\nprintf(\"student4\");\n}"];
        $error = '';
        $submissionid1 = $this->vplonefile->add_submission($this->students[4]->id, $files, 'algo', $error);
        if ($submissionid1 == 0 || $error != '') {
            $this->fail($error);
        }
        $this->submission1 = new mod_vpl_submission_CE($this->vplonefile, $submissionid1);

        $files = ['a.c' => "int main(){\nprintf(\"student4 second\");\n}"];
        $error = '';
        $submissionid2 = $this->vplonefile->add_submission($this->students[4]->id, $files, '', $error);
        if ($submissionid2 == 0 || $error != '') {
            $this->fail($error);
        }
        $this->submission2 = new mod_vpl_submission_CE($this->vplonefile, $submissionid2);

        $this->setUser($this->teachers[1]);
        $gradeinfo = new stdClass();
        $gradeinfo->grade = 7.5;
        $gradeinfo->comments = '- Regular done!';
        $this->submission2->set_grade($gradeinfo);
    }

    /**
     * Method to test export user data for student.
     */
    public function test_export_user_data_for_student(): void {
        $this->export_set_up();
        $contexts = $this->provider->get_contexts_for_userid($this->students[4]->id);
        $context = $this->vplonefile->get_context();
        $this->assertEquals($context, $contexts->current());
        $approved = new approved_contextlist($this->students[4], 'mod_vpl', [$context->id]);
        $this->provider->export_user_data($approved);
        $writer = writer::with_context($context);

        $data = $writer->get_data([]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals($this->vplonefile->get_instance()->id, $data->id);
        $this->assertEquals('One file', $data->name);
        $this->assertEquals('Short description', $data->shortdescription);
        $gradestr = get_string('grademax', 'core_grades') . ': ' . format_float(10, 5, true, true);
        $this->assertEquals($gradestr, $data->grade);

        $sub1instance = $this->submission1->get_instance();
        $data = $writer->get_data([get_string('privacy:submissionpath', 'vpl', 1)]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals(transform::datetime($sub1instance->datesubmitted), $data->datesubmitted);
        $this->assertEquals('algo', $data->comments);
        $this->assertEquals(0, $data->nevaluations);

        $sub2instance = $this->submission2->get_instance();
        $data = $writer->get_data([get_string('privacy:submissionpath', 'vpl', 2)]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals(transform::datetime($sub2instance->datesubmitted), $data->datesubmitted);
        $this->assertEquals('', $data->comments);
        $this->assertEquals(0, $data->nevaluations);
        $this->assertEquals(transform::datetime($sub2instance->dategraded), $data->dategraded);
        $this->assertEquals($sub2instance->grade, $data->grade);
        $this->assertEquals('- Regular done!', $data->gradercomments);

        $data = $writer->get_data([get_string('privacy:submissionpath', 'vpl', 3)]);
        $this->assertEquals([], $data);
    }

    /**
     * Method to test export user data with variation.
     */
    public function test_export_user_data_with_variation(): void {
        $contexts = $this->provider->get_contexts_for_userid($this->students[2]->id);
        $context = $this->vplvariations->get_context();
        $this->assertEquals($context, $contexts->current());
        $approved = new approved_contextlist($this->students[2], 'mod_vpl', [$context->id]);
        $this->provider->export_user_data($approved);
        $writer = writer::with_context($context);

        $data = $writer->get_data([]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals($this->vplvariations->get_instance()->id, $data->id);
        $this->assertEquals('Variations', $data->name);
        $this->assertEquals('', $data->shortdescription);
        $gradestr = get_string('grademax', 'core_grades') . ': ' . format_float(10, 5, true, true);
        $this->assertEquals($gradestr, $data->grade);

        $data = $writer->get_data([get_string('privacy:variationpath', 'vpl')]);
        $this->setUser($this->students[2]);
        $userid = $this->students[2]->id;
        $res = $this->vplvariations->get_variation($userid);
        $this->assertEquals($res->vpl, $data->vpl);
        $this->assertEquals($userid, $data->userid);
        $this->assertEquals($res->description, $data->variation);
    }

    /**
     * Method to test export user data for grader.
     */
    public function test_export_user_data_for_grader(): void {
        $this->export_set_up();
        $contexts = $this->provider->get_contexts_for_userid($this->teachers[1]->id);
        $context = $this->vplonefile->get_context();
        $this->assertEquals($context, $contexts->current());
        $approved = new approved_contextlist($this->teachers[1], 'mod_vpl', [$context->id]);
        $this->provider->export_user_data($approved);
        $writer = writer::with_context($context);

        $this->assertTrue($writer->has_any_data());
        $data = $writer->get_data([]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals($this->vplonefile->get_instance()->id, $data->id);
        $this->assertEquals('One file', $data->name);
        $data = $writer->get_data([get_string('privacy:submissionpath', 'vpl', 1)]);
        $this->assertInstanceOf('stdClass', $data);
        $this->assertEquals('', $data->comments);
        $this->assertEquals(0, $data->nevaluations);
        $this->assertEquals(7.5, $data->grade);
        $this->assertEquals('- Regular done!', $data->gradercomments);

        $data = $writer->get_data([get_string('privacy:submissionpath', 'vpl', 2)]);
        $this->assertEquals([], $data);
    }

    /**
     * Method to test export user data with running processes.
     */
    public function test_export_user_data_with_running_processes(): void {
        global $DB;
        $instance = $this->vplonefile->get_instance();
        $vplid = $instance->id;
        $userid = $this->students[0]->id;
        for ($i = 1; $i < 4; $i++) {
            $parms = [
                'userid' => $userid,
                'vpl' => $vplid,
                'server' => 'https://www.server' . $i . '.com',
                'type' => 0,
                'start_time' => time(),
                'adminticket' => 'secret',
            ];
            $DB->insert_record(VPL_RUNNING_PROCESSES, $parms);
        }
        $context = $this->vplonefile->get_context();
        $approved = new approved_contextlist($this->students[0], 'mod_vpl', [$context->id]);
        $this->provider->export_user_data($approved);
        $writer = writer::with_context($context);
        for ($i = 1; $i < 4; $i++) {
            $data = $writer->get_data([get_string('privacy:runningprocesspath', 'vpl', $i) ]);
            $this->assertInstanceOf('stdClass', $data);
            $this->assertEquals($vplid, $data->vpl);
            $this->assertEquals($userid, $data->userid);
            $this->assertEquals('www.server' . $i . '.com', $data->server);
        }
    }

    /**
     * Method to test export_user_preferences.
     */
    public function test_export_user_preferences(): void {
        $this->setUser($this->students[0]);
        $preferences = (object)[
            'editorTheme' => 'dark',
            'editorShowInvisibles' => true,
            'terminalFontSize' => 12,
        ];
        userpreferences::update($preferences);
        $context = \context_system::instance();
        $this->provider->export_user_preferences($this->students[0]->id);
        $writer = writer::with_context($context);
        $data = $writer->get_user_preferences('mod_vpl');
        // The terminalFontSize default is (12), so it is stripped.
        $expected = 'editorTheme: dark, editorShowInvisibles: 1';
        $tag = \mod_vpl\util\userpreferences::PREFERENCE_NAME;
        $this->assertTrue(property_exists($data, $tag));
        $this->assertEquals($expected, $data->{$tag}->value);
    }
    /**
     * Method to test provider::delete_data_for_all_users_in_context.
     */
    public function test_delete_data_for_all_users_in_context(): void {
        $removelist = [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork];
        $users = [$this->students[0], $this->students[1], $this->students[2], $this->editingteachers[0], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [$this->vplonefile, $this->vplteamwork],
            [],
        ];
        foreach ($removelist as $remove) {
            $this->provider->delete_data_for_all_users_in_context($remove->get_context());
            for ($i = 0; $i < count($users); $i++) {
                if (($key = array_search($remove, $usersvpls[$i])) !== false) {
                    array_splice($usersvpls[$i], $key, 1);
                }
            }
            for ($i = 0; $i < count($users); $i++) {
                $userid = $users[$i]->id;
                $vpls = $usersvpls[$i];
                $contexts = $this->provider->get_contexts_for_userid($userid);
                $this->assertCount(count($vpls), $contexts, "User {$users[$i]->username}");
                $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
            }
        }
    }

    /**
     * Method to test provider::delete_data_for_user.
     */
    public function test_delete_data_for_user(): void {
        // The editingteacher0 graded the submission of student 1. editingteacher0 must goes first to simplify tests.
        $users = [$this->editingteachers[0], $this->students[0], $this->students[1], $this->students[2], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplteamwork],
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [],
        ];
        for ($i = 0; $i < count($users); $i++) {
            $userid = $users[$i]->id;
            $vpls = $usersvpls[$i];
            $contexts = $this->provider->get_contexts_for_userid($userid);
            $this->assertEquals(count($vpls), $contexts->count(), "User {$users[$i]->username}");
            $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
        }
        // Remove first context of each user.
        for ($n = 0; $n < count($users); $n++) {
            $contextids = [];
            $user = $users[$n];
            if (count($usersvpls[$n]) > 0) {
                $contextids = [$usersvpls[$n][0]->get_context()->id];
                array_splice($usersvpls[$n], 0, 1);
                $approved = new approved_contextlist($user, 'mod_vpl', $contextids);
                $this->assertEquals(1, $approved->count(), "User {$user->username}");
                $userid = $user->id;
                $ncontextsbefore = $this->provider->get_contexts_for_userid($userid)->count();
                $this->provider->delete_data_for_user($approved);
                $ncontextsafter = $this->provider->get_contexts_for_userid($userid)->count();
                $this->assertEquals($ncontextsbefore - 1, $ncontextsafter, "User {$user->username}");
            }

            for ($i = 0; $i < count($users); $i++) {
                $userid = $users[$i]->id;
                $vpls = $usersvpls[$i];
                $contexts = $this->provider->get_contexts_for_userid($userid);
                $this->assertEquals(count($vpls), $contexts->count(), "User {$users[$i]->username}");
                $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
            }
        }
        // Remove all context of each user.
        for ($n = 0; $n < count($users); $n++) {
            $contextids = [];
            $user = $users[$n];
            $info = "";
            foreach ($usersvpls[$n] as $vpl) {
                $contextids[] = $vpl->get_context()->id;
                $info .= $vpl->get_instance()->name . " | ";
            }
            $approved = new approved_contextlist($user, 'mod_vpl', $contextids);
            $this->assertEquals(count($usersvpls[$n]), $approved->count(), "User {$user->username} {$info}");
            $this->provider->delete_data_for_user($approved);
            $ncontextsafter = $this->provider->get_contexts_for_userid($userid)->count();
            $this->assertEquals(0, $ncontextsafter, "User {$user->username} {$info}");
            $usersvpls[$n] = [];
            for ($i = 0; $i < count($users); $i++) {
                $userid = $users[$i]->id;
                $vpls = $usersvpls[$i];
                $contexts = $this->provider->get_contexts_for_userid($userid);
                $this->assertEquals(count($vpls), $contexts->count(), "User {$users[$i]->username}");
                $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
            }
        }
    }

    /**
     * Method to test provider::delete_data_for_users one user.
     */
    public function test_delete_data_for_users_one_user(): void {
        // The editing teacher 0 graded the submission of student 1. Teacher 0 must goes first to simplify tests.
        $users = [$this->editingteachers[0], $this->students[0], $this->students[1], $this->students[2], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplteamwork],
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [],
        ];

        // Remove first context of each user.
        for ($n = 0; $n < count($users); $n++) {
            if (count($usersvpls[$n]) == 0) {
                continue;
            }
            $context = $usersvpls[$n][0]->get_context();
            $approved = new approved_userlist($context, 'mod_vpl', [$users[$n]->id]);
            array_splice($usersvpls[$n], 0, 1);

            $this->provider->delete_data_for_users($approved);

            for ($i = 0; $i < count($users); $i++) {
                $userid = $users[$i]->id;
                $vpls = $usersvpls[$i];
                $contexts = $this->provider->get_contexts_for_userid($userid);
                $this->assertCount(count($vpls), $contexts, "User {$users[$i]->username}");
                $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
            }
        }
    }

    /**
     * Method to test provider::delete_data_for_users many users.
     */
    public function test_delete_data_for_users(): void {
        $allvpls = [$this->vplnotavailable, $this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork];
        $users = [$this->students[0], $this->students[1], $this->students[2], $this->editingteachers[0], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [$this->vplonefile, $this->vplteamwork],
            [],
        ];
        $userlist = [];
        foreach ($users as $user) {
            $userlist[] = $user->id;
        }
        foreach ($allvpls as $vpl) {
            $context = $vpl->get_context();
            $approved = new approved_userlist($context, 'mod_vpl', $userlist);

            $this->provider->delete_data_for_users($approved);

            for ($i = 0; $i < count($users); $i++) {
                $userid = $users[$i]->id;
                $vpls = &$usersvpls[$i];
                if (($key = array_search($vpl, $vpls)) !== false) {
                    array_splice($vpls, $key, 1);
                }
                $contexts = $this->provider->get_contexts_for_userid($userid);
                $this->assertCount(count($vpls), $contexts, "User {$users[$i]->username}");
                $this->check_vpls_contexts($vpls, $contexts, "User {$users[$i]->username}");
            }
        }
    }

    /**
     * Method to test provider::get_users_in_context.
     */
    public function test_get_users_in_context(): void {
        $vpls = [$this->vplnotavailable, $this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork];
        $users = [$this->students[0], $this->students[1], $this->students[2], $this->editingteachers[0], $this->students[5]];
        $usersvpls = [
            [$this->vplonefile, $this->vplmultifile, $this->vplvariations, $this->vplteamwork],
            [$this->vplmultifile, $this->vplvariations, $this->vplteamwork, $this->vploverrides],
            [$this->vplvariations, $this->vploverrides],
            [$this->vplonefile, $this->vplteamwork],
            [],
        ];
        foreach ($vpls as $vpl) {
            $context = $vpl->get_context();
            $userlist = new userlist($context, 'mod_vpl');
            $this->provider->get_users_in_context($userlist);
            $expecteduserids = [];
            for ($i = 0; $i < count($users); $i++) {
                if (array_search($vpl, $usersvpls[$i]) !== false) {
                    $expecteduserids[] = $users[$i]->id;
                }
            }
            $a1 = $expecteduserids;
            $a2 = $userlist->get_userids();
            sort($a1);
            sort($a2);
            $this->assertEquals($a1, $a2);
        }
    }
}
