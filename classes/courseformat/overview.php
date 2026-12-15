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
 * Class for VPL overview feature integration.
 *
 * @package mod_vpl
 * @copyright 2025 onwards Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author Juan Carlos Rodríguez-del-Pino <jc.rodriguezdelpino@ulpgc.es>
 */

namespace mod_vpl\courseformat;

use cm_info;
use core_courseformat\local\overview\overviewitem;
use core\output\action_link;
use mod_vpl\dates;
use moodle_url;

/**
 * VPL overview integration.
 *
 * @copyright 2025 onwards Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author Juan Carlos Rodríguez-del-Pino <jc.rodriguezdelpino@ulpgc.es>
 */
if (!class_exists(\core_courseformat\activityoverviewbase::class)) {
    return;
}

class overview extends \core_courseformat\activityoverviewbase {
    /** @var \mod_vpl $vpl the vpl object. */
    private $vpl;

    /** @var \stdClass $submissionstatus the submission status object. */
    private $submissionsstatus;

    /** @var \core\output\renderer_helper|null The renderer helper. */
    private $rendererhelper;
    /**
     * Constructor.
     *
     * @param cm_info $cm the course module instance.
     * @param \core\output\renderer_helper $rendererhelper the renderer helper.
     */
    public function __construct(cm_info $cm, $rendererhelper = null) {
        require_once(dirname(__FILE__) . '/../../locallib.php');
        parent::__construct($cm);
        $this->rendererhelper = $rendererhelper;
        $this->vpl = new \mod_vpl($this->cm->id);
    }

    /**
     * Get submissions status.
     *
     * @return \stdClass
     */
    public function get_submissions_status(): \stdClass {
        if (!isset($this->submissionsstatus)) {
            $this->submissionsstatus = $this->vpl->get_submissions_status();
        }
        return $this->submissionsstatus;
    }
    public function get_due_date_overview(): ?overviewitem {
        global $USER;

        $dates = new dates($this->cm, $USER->id);
        $duedate = $dates->get_due_date();
        return new overviewitem(
            get_string('duedate', 'mod_vpl'),
            $duedate,
            empty($duedate) ? '-' : userdate($duedate)
        );
    }

    public function get_actions_overview(): ?overviewitem {
        if ($this->vpl->is_teacher()) {
            $status = $this->get_submissions_status();
            $needgrading = $status->subcount - $status->gradedcount;
            if ($this->vpl->get_grade() != 0 && $needgrading > 0) {
                $alertlabel = get_string('numberofsubmissionsneedgrading', 'assign');
                $name = get_string('gradeverb');
                $content = new action_link(
                    new moodle_url(
                        '/mod/vpl/views/submissionslist.php',
                        ['id' => $this->cm->id, 'selection' => 'notgraded']
                    ),
                    $name,
                    null,
                    ['class' => 'btn btn-outline-secondary']
                );
                return new overviewitem(
                    get_string('actions'),
                    $name,
                    $content,
                    'center',
                    $needgrading,
                    $alertlabel
                );
            }
        } else if ($this->vpl->is_submit_able()) {
            $name = get_string('submit');
            $content = new action_link(
                new moodle_url('/mod/vpl/forms/edit.php', ['id' => $this->cm->id]),
                get_string('dueeventaction', 'mod_vpl'),
                null,
                ['class' => 'btn btn-outline-secondary']
            );
            return new overviewitem(
                get_string('actions'),
                $name,
                $content,
                'center'
            );
        }
        return null;
    }

    public function get_extra_overview_items(): array {
        global $USER;
        $submissionstatusoverview = null;
        $submissionsoverview = null;
        $gradedsubmissionsoverview = null;
        if (
            $this->vpl->has_capability(VPL_GRADE_CAPABILITY) ||
                $this->vpl->has_capability(VPL_MANAGE_CAPABILITY)
        ) {
            $status = $this->get_submissions_status();
            $content = new action_link(
                new moodle_url('/mod/vpl/views/submissionslist.php', ['id' => $this->cm->id]),
                get_string('submissions_overview_short', 'mod_vpl', $status),
                null,
                ['class' => 'btn btn-outline-secondary']
            );
            $submissionsoverview = new overviewitem(
                get_string('submissions', 'mod_vpl'),
                $status->ugcount,
                $content,
                'center'
            );
            if ($this->vpl->get_grade() != 0) {
                $content = new action_link(
                    new moodle_url(
                        '/mod/vpl/views/submissionslist.php',
                        ['id' => $this->cm->id, 'selection' => 'graded']
                    ),
                    get_string('submissions_graded_overview_short', 'mod_vpl', $status),
                    null,
                    ['class' => 'btn btn-outline-secondary']
                );
                $gradedsubmissionsoverview = new overviewitem(
                    get_string('graded', 'mod_vpl'),
                    $status->gradedcount,
                    $content,
                    'center'
                );
            }
        } else {
            if (
                $this->vpl->has_capability(VPL_SUBMIT_CAPABILITY) &&
                    $this->vpl->is_visible()
            ) {
                $userstatus = $this->vpl->last_user_submission($USER->id);
                if (!$userstatus) {
                    $content = get_string('nosubmission', 'mod_vpl');
                    $status = 0;
                } else {
                    $status = $userstatus->datesubmitted;
                    $content = new action_link(
                        new moodle_url(
                            '/mod/vpl/forms/submissionview.php',
                            ['id' => $this->cm->id, 'userid' => $USER->id]
                        ),
                        userdate($userstatus->datesubmitted)
                    );
                }
                $submissionstatusoverview = new overviewitem(
                    get_string('submission', 'mod_vpl'),
                    $status,
                    $content,
                    'center'
                );
            }
        }
        return [
            'submissions' => $submissionsoverview,
            'gradedsubmissions' => $gradedsubmissionsoverview,
            'submissionstatus' => $submissionstatusoverview,
        ];
    }
}
