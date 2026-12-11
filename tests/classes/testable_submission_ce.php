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

namespace mod_vpl\tests;

use mod_vpl_submission_CE;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/mod/vpl/vpl_submission_CE.class.php');

/**
 * Submission fixture that avoids contacting a real jail server.
 */
class testable_submission_ce extends mod_vpl_submission_CE {
    /**
     * Process passed to the last jail reaction.
     *
     * @var stdClass|false|null
     */
    public $reactionprocess = null;

    /**
     * Fake a successful execution request.
     *
     * @param object $data Data to send to the jail server.
     * @param int $maxmemory Maximum memory.
     * @param string $server Selected server.
     * @return array Jail response.
     */
    public function jailrequestaction($data, $maxmemory, &$server) {
        $server = 'https://jail.example.invalid';
        return [
            'monitorticket' => 'monitor-test',
            'executionticket' => 'execution-test',
            'adminticket' => 'admin-test',
            'port' => 8080,
            'secureport' => 8443,
        ];
    }

    /**
     * Fake a successful result or stop response.
     *
     * @param string $action Requested action.
     * @param stdClass|false $processinfo Running process information.
     * @return array Jail response.
     */
    public function jailreaction($action, $processinfo = false) {
        $this->reactionprocess = $processinfo;
        return [
            'interactive' => 1,
            'compilation' => '',
            'executed' => 0,
            'execution' => '',
            'running' => 1,
        ];
    }
}
