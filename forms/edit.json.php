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
 * Processes AJAX requests from IDE
 *
 * Compatibility: qtype_vplquestion uses the VPLUI request/response contract for
 * resetfiles, run, debug, evaluate, retrieve, cancel and getjails.
 *
 * @package mod_vpl
 * @copyright 2012 Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author Juan Carlos Rodríguez-del-Pino <jcrodriguez@dis.ulpgc.es>
 */

define('AJAX_SCRIPT', true);

require(__DIR__ . '/../../../config.php');

global $PAGE, $OUTPUT, $USER;

$result = new stdClass();
$result->success = true;
$result->response = new stdClass();
$result->error = '';
try {
    require_once(dirname(__FILE__) . '/edit.class.php');
    $id = required_param('id', PARAM_INT); // Course module id.
    [$course, $cm] = get_course_and_cm_from_cmid($id, 'vpl');
    require_login($course);

    $action = required_param('action', PARAM_ALPHANUMEXT);
    $userid = optional_param('userid', false, PARAM_INT);
    $subid = optional_param('subid', false, PARAM_INT);
    $copy = optional_param('privatecopy', false, PARAM_INT);
    $vpl = new mod_vpl($id);
    $allow = $vpl->has_capability(VPL_SUBMIT_CAPABILITY) || $vpl->is_teacher();
    if (! $allow) {
        throw new Exception(get_string('notavailable'));
    }
    $modevplquestion = $vpl->is_vpl_question_mode();
    // Check for allowed actions for students in VPL question mode.
    if ($modevplquestion && !$vpl->is_teacher()) {
        // Intencional behavior: students in VPL question mode are only allowed to perform certain actions,
        // and without requiring passing common access conditions.
        // This request commonly came from the VPL question interface.
        // Note that actions like 'save' or 'update' are not allowed for students in VPL question mode.
        $allowedactions = ['run', 'debug', 'evaluate', 'retrieve', 'cancel', 'getjails'];
        if (!in_array($action, $allowedactions)) {
            throw new Exception(get_string('notavailable'));
        }
        // Students in VPL question mode bypass common access checks for allowed actions.
        // The risk of this behavior is outside VPL plugin.
    } else {
        require_login($course, true, $cm);
    }
    $PAGE->set_url(new moodle_url('/mod/vpl/forms/edit.json.php', [
            'id' => $id,
            'action' => $action,
    ]));
    echo $OUTPUT->header(); // Send headers.
    \mod_vpl\util\phpconfig::increase_memory_limit();
    $rawdata = file_get_contents("php://input");
    $rawdatasize = strlen($rawdata);
    $contentlength = $_SERVER['CONTENT_LENGTH'] ?? null;
    if ($contentlength !== null && $contentlength != $rawdatasize) {
        throw new moodle_exception('error:requestlengthmismatch', VPL, '', [
            'expected' => $contentlength,
            'actual' => $rawdatasize,
        ]);
    }
    $actiondata = json_decode($rawdata, null, 512, JSON_INVALID_UTF8_SUBSTITUTE);
    mod_vpl_edit::checksesskey($vpl, $actiondata);
    $cansubmit = $vpl->is_submit_able() || $modevplquestion;
    $canview = $vpl->is_visible() || $modevplquestion;
    if (! $userid || $userid == $USER->id) { // Acting on own submission.
        $ownsubmission = true;
        $userid = $USER->id;
        $vpl->require_capability(VPL_SUBMIT_CAPABILITY);
        $vpl->restrictions_check();
    } else { // Acting on other user submission.
        $ownsubmission = false;
        $vpl->require_capability(VPL_GRADE_CAPABILITY);
    }
    $instance = $vpl->get_instance();
    switch ($action) {
        case 'save':
            if (! $cansubmit) {
                throw new Exception(get_string('notavailable'));
            }
            if (! $ownsubmission) {
                $vpl->require_capability(VPL_MANAGE_CAPABILITY);
            }
            $files = mod_vpl_edit::filesfromide($actiondata->files);
            if (empty($actiondata->comments)) {
                $actiondata->comments = '';
            }
            if (empty($actiondata->version)) {
                $actiondata->version = -1;
            } else {
                $actiondata->version = (int) $actiondata->version;
            }
            $result->response = mod_vpl_edit::save($vpl, $userid, $files, $actiondata->comments, $actiondata->version);
            break;
        case 'update':
            if (! $cansubmit) {
                throw new Exception(get_string('notavailable'));
            }
            $files = mod_vpl_edit::filesfromide($actiondata->files);
            $filestodelete = isset($actiondata->filestodelete) ? $actiondata->filestodelete : [];
            $result->success = mod_vpl_edit::update(
                $vpl,
                $USER->id,
                $actiondata->processid,
                $files,
                $filestodelete
            );
            break;
        case 'resetfiles':
            if (! $cansubmit) {
                throw new Exception(get_string('notavailable'));
            }
            $files = mod_vpl_edit::get_requested_files($vpl);
            $result->response->files = mod_vpl_edit::filestoide($files);
            break;
        case 'load':
            if (! $canview) {
                throw new Exception(get_string('notavailable'));
            }
            if (isset($actiondata->submissionid)) {
                $subid = $actiondata->submissionid;
            }
            // Only teachers can load not the last submissions.
            if ($subid && $vpl->is_teacher()) {
                $load = mod_vpl_edit::load($vpl, $userid, $subid);
            } else { // Load last submission.
                $load = mod_vpl_edit::load($vpl, $userid);
            }
            if ($copy) {
                $load->version = -1;
                $load->hassubmittedfiles = false;
            }
            $load->files = mod_vpl_edit::filestoide($load->files);
            $result->response = $load;
            break;
        case 'run':
        case 'debug':
        case 'evaluate':
            if (! $canview || ($action === 'evaluate' && ! $cansubmit)) {
                throw new Exception(get_string('notavailable'));
            }
            // Action available for teachers even if not enabled for students.
            if (! $instance->$action && ! $vpl->is_teacher()) {
                throw new Exception(get_string('notavailable'));
            }
            // The request URL identifies the submission owner; run() records $USER as the task owner.
            $result->response = mod_vpl_edit::execute($vpl, $userid, $action, $actiondata);
            break;
        case 'retrieve':
        case 'cancel':
            $result->response = mod_vpl_edit::process_action($vpl, $USER->id, $action, $actiondata);
            break;
        case 'getjails':
            if (! $cansubmit) {
                throw new Exception(get_string('notavailable'));
            }
            $result->response->servers = vpl_jailserver_manager::get_https_server_list($vpl->get_instance()->jailservers);
            break;
        case 'directrun':
            if (! $cansubmit) {
                throw new Exception(get_string('notavailable'));
            }
            $actiondata->files = mod_vpl_edit::filesfromide($actiondata->files);
            $result->response = mod_vpl_edit::directrun($vpl, $USER->id, $actiondata);
            break;
        default:
            throw new moodle_exception('invalidaction', 'error');
    }
    if ($result->response === null) {
        $result->success = false;
        $result->error = "Response is null for $action";
    } else {
        $duedate = $vpl->get_effective_setting('duedate', $userid);
        $timeleft = $duedate - time();
        $hour = 60 * 60;
        if ($duedate > 0 && $timeleft > -$hour) {
            $result->response->timeLeft = $timeleft;
        }
    }
} catch (\Throwable $e) {
    $result->success = false;
    $result->error = $e->getMessage();
}
echo json_encode($result);
die();
