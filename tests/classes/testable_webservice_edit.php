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
 * Webservice implementation backed by the test editor.
 *
 * @package mod_vpl
 * @copyright 2026 Juan Carlos Rodriguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_vpl\tests;

/**
 * Simulate successful jail requests while preserving missing-process errors.
 */
class testable_webservice_edit extends testable_edit {
    /** @var bool[] Successful evaluations indexed by VPL and user ID. */
    protected static $evaluations = [];

    /**
     * Record execution without contacting an execution server.
     *
     * @param \mod_vpl $vpl VPL activity.
     * @param int $userid Process owner.
     * @param string $action Requested action.
     * @param array $options Execution options.
     * @return \stdClass Editor response.
     */
    public static function execute($vpl, $userid, $action, $options = []) {
        $lastsubmission = $vpl->last_user_submission($userid);
        if (!$lastsubmission && !$vpl->is_example() && $action !== 'test_evaluate') {
            throw new \Exception(get_string('nosubmission', VPL));
        }
        if ($action === 'evaluate') {
            if ($vpl->is_example() || !$lastsubmission) {
                $submission = new \mod_vpl_example_CE($vpl);
            } else {
                $submission = new \mod_vpl_submission_CE($vpl, $lastsubmission, true);
            }
            if (!$submission->has_submitted_files()) {
                throw new \Exception(get_string('evaluatenofiles', VPL));
            }
        }
        $vplid = $vpl->get_instance()->id;
        self::$calls[] = ['execute', $vplid, $userid, $action, $options];
        self::$evaluations["$vplid:$userid"] = true;
        return (object) [
            'server' => 'jail.example',
            'monitorPath' => 'monitor-test/monitor',
            'port' => 8080,
            'securePort' => 8443,
        ];
    }

    /**
     * Retrieve a simulated result only after a successful execution.
     *
     * @param \mod_vpl $vpl VPL activity.
     * @param int $userid Process owner.
     * @param int $processid Process ID.
     * @return \stdClass Editor response.
     */
    public static function retrieve_result(\mod_vpl $vpl, int $userid, $processid = -1) {
        $vplid = $vpl->get_instance()->id;
        if (!isset(self::$evaluations["$vplid:$userid"])) {
            return \mod_vpl_edit::retrieve_result($vpl, $userid, $processid);
        }
        self::$calls[] = ['retrieve', $vplid, $userid, $processid];
        return (object) [
            'compilation' => '',
            'evaluation' => '',
            'grade' => '7',
        ];
    }
}
