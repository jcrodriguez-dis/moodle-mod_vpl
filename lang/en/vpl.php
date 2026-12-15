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
 * English language strings for the VPL module.
 *
 * @author Juan Carlos Rodríguez-del-Pino <jc.rodriguezdelpino@ulpgc.es>
 * @copyright 2010-2025 Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @var array $string
 * @package mod_vpl
 */

$string['VPL_COMPILATIONFAILED'] = 'The compilation or preparation of execution has failed';
$string['VPL_STR_REMOVED_SUBMITTED_FILES'] = 'Removed submitted files due to conflict with internal VPL or teacher files:';
$string['about'] = 'About';
$string['acceptcertificates'] = 'Ignore execution server certificate errors';
$string['acceptcertificates_description'] = 'Checking this option will allow encrypted connections to execution servers even if
their certificate is not trusted.
For security reasons, this is not recommended for production environments,
but it can be useful for testing and development purposes.';
$string['activateurlfiltering'] = 'Enable URL filtering';
$string['activity_mode'] = 'Activity mode';
$string['activity_mode_basedon'] = 'Based on';
$string['activity_mode_basedon_help'] = 'This mode indicates that the activity is to be used as a template for other activities to inherit from.<br>It also prevents students from accessing the activity.';
$string['activity_mode_help'] = 'Change the access rules and behavior of the activity. The modes are:
<ul>
<li><b>Normal</b>: No changes to the default behavior.</li>
<li><b>No students</b>: This mode prevents students from accessing the activity.</li>
<li><b>Students read-only</b>: This mode <b>grants</b> students access the activity in readonly mode.</li>
<li><b>Based on</b>: The activity is a template to be inherited by other activities plus "No students" mode.</li>
<li><b>VPL question</b>: The activity is adapted for use in the VPL question type, prevents students from accessing the activity.</li>
<li><b>Example</b>: The students can run and debug requested files but readonly.</li>
</ul>';
$string['activity_mode_no_students'] = 'No students';
$string['activity_mode_no_students_help'] = 'This mode prevents students from accessing the activity.<br>Regardless of other settings, students will not be able to access it.';
$string['activity_mode_normal'] = 'Normal';
$string['activity_mode_normal_help'] = 'This is the default mode, no changes to the default behavior.<br>';
$string['activity_mode_students_readonly'] = 'Students read-only';
$string['activity_mode_students_readonly_help'] = 'This mode grants students access to the activity in read-only mode.<br>Regardless of other settings, students can view the activity and its content, but they cannot edit or submit code.';
$string['activity_mode_vplquestion'] = 'VPL question';
$string['activity_mode_vplquestion_help'] = 'This mode is used to adapt the activity for use in the VPL question type.<br>It prevents students from accessing the activity.<br>';
$string['addfile'] = 'Add file';
$string['addoverride'] = 'Add an override';
$string['advanced'] = 'Advanced';
$string['allfiles'] = 'All files';
$string['allowcapturecamera'] = 'Allow browser access to camera';
$string['allowcapturemicrophone'] = 'Allow browser access to microphone';
$string['allowreloadinexam'] = 'Enable reload in exam';
$string['allowspellchecking'] = 'Enable spell checking';
$string['allowuserquitseb'] = 'Enable quitting of SEB';
$string['allsubmissions'] = 'All submissions';
$string['always_use_ws'] = 'Always use unencrypted (ws) websocket protocol';
$string['always_use_wss'] = 'Always use encrypted (wss) websocket protocol';
$string['anyfile'] = 'Any file';
$string['archive'] = 'ZIP archive';
$string['archivefilesignored'] = '{$a} additional archive files were ignored because the maximum number of files was reached.';
$string['archivereplace'] = 'Replace only files present in archive';
$string['archivereplacedelete'] = 'Replace all files and delete files not present in archive';
$string['attemptnumber'] = 'Attempt number {$a}';
$string['autodetect'] = 'Autodetect';
$string['automaticevaluation'] = 'Automatic evaluation';
$string['automaticgrading'] = 'Automatic grade';
$string['automaticgrading_help'] = 'If set to Yes, the grade proposed by the automatic evaluation will be applied as the grade for this activity.<br>
If set to No, no grade will be applied by this activity; teachers will have to review proposed grades in order to apply them manually.';
$string['averageperiods'] = 'Average periods {$a}';
$string['averagetime'] = 'Average time {$a}';
$string['backupallsubmissions'] = 'Include all students\' submissions in backup';
$string['backupallsubmissions_description'] = 'If set to No, only the last submission will be included -common behavior-.<br>
If user choice is set, the user can choose to include the last one or all submissions and the <b>backup may be huge</b>.<br>
If set to Yes, all submissions will be included and the <b>backup may be huge</b>.';
$string['backupallsubmissions_help'] = 'If set to No, only the last submission will be included -common behavior-.<br>
If set to Yes, all submissions will be included and the <b>backup may be huge</b>.';
$string['backupallsubmissions_no'] = 'No: only the last submission will be included -common behavior-';
$string['backupallsubmissions_user_choice'] = 'User choice: Not recommended, the backup may be huge';
$string['backupallsubmissions_yes'] = 'Yes: NOT RECOMMENDED, the backup may be huge';
$string['basedon'] = 'Based on';
$string['basedon_chain_broken'] = 'Error: The chain of based-on activities is broken. Please, review based-on activities.';
$string['basedon_deleted'] = 'Error: The based-on activity missed (was deleted?). Please, set the based-on activity.';
$string['basedon_help'] = 'This option describes a system of inheritance for execution scripts.<br>
Execution scripts will be concatenated, first the parent (the base), then the child (this VPL). Several bases can be chained, resulting in multiple concatenations.';
$string['basedon_missed'] = 'The based-on activity was missed by restoring/importing. Please, include "{$a}"';
$string['basic'] = 'Basic';
$string['binaryfile'] = 'Binary File';
$string['breakpoint'] = 'Breakpoint';
$string['browsernoaudio'] = 'Your browser does not support the audio element.';
$string['browsernovideo'] = 'Your browser does not support the video element.';
$string['browserupdate'] = 'Please update your browser to the last version<br />or use another that supports Websocket.';
$string['calculate'] = 'Calculate';
$string['calculate_help'] = 'Calculate grade from grade reductions in comments.<br>
Syntax for grade reduction is <pre>-&nbsp;Text&nbsp;(-points)</pre> (one line by reduction).';
$string['calendardue'] = 'VPL submission is due';
$string['calendarexpectedon'] = 'VPL submission expected';
$string['changesNotSaved'] = 'Changes have not been saved';
$string['check_jail_servers'] = 'Check execution servers';
$string['check_jail_servers_help'] = "<p>This page checks and shows the status of execution servers used.</p>";
$string['check_running_tasks'] = 'Check course running tasks';
$string['check_running_tasks_help'] = "<p>This page checks and shows the status of running tasks on current course.</p>";
$string['checkforcourse'] = 'Check for course {$a}';
$string['checkgroups'] = 'Check groups consistency';
$string['checkseb'] = 'Check Safe Exam Browser';
$string['checksitewide'] = 'Check sitewide';
$string['clicktoshow'] = 'Click to show';
$string['clipboard'] = 'Clipboard';
$string['closed'] = 'Closed';
$string['comments'] = 'Comments';
$string['compilation'] = 'Compilation';
$string['concatenatedscripts'] = 'Concatenated execution scripts';
$string['concatenatedscripts_help'] = 'This page shows the actual contents of execution scripts. If this VPL is based on another, scripts are concatenated. If any script is empty, then the default script is used.';
$string['confirmoverridedeletion'] = 'Are you sure you want to delete this override set?';
$string['connected'] = 'connected';
$string['connecting'] = 'connecting';
$string['connection_closed'] = 'connection closed';
$string['connection_fail'] = 'connection fail';
$string['console'] = 'Console';
$string['control'] = 'Control';
$string['copy'] = 'Copy';
$string['copy_help'] = 'Copy this submission in own editor (opens a new window)';
$string['copytoclipboard'] = 'Copy to clipboard';
$string['copytoclipboarderror'] = 'Failed to copy to clipboard.';
$string['copytoclipboardsuccess'] = 'Copied!';
$string['create_new_file'] = 'Create a new file';
$string['crontask'] = 'VPL background processing';
$string['crontask_check_vpljs'] = 'Report VPL Jail Servers';
$string['currentstatus'] = 'Current status';
$string['customizedscript'] = 'Customized script';
$string['cut'] = 'Cut';
$string['datesubmitted'] = 'Date submitted';
$string['debug'] = 'Debug';
$string['debug_help'] = 'Allows students to debug their code in the editor. Teachers can always debug any submission.';
$string['debugging'] = 'Debugging';
$string['debugscript'] = 'Debug script';
$string['debugscript_help'] = 'Select the debug script to use in this activity.<br>Customized indicates that the debug script has been set with a custom script.';
$string['defaultevaluatescript'] = 'Default evaluation script';
$string['defaultexefilesize'] = 'Maximum default execution file size';
$string['defaultexememory'] = 'Maximum default memory used';
$string['defaultexeprocesses'] = 'Maximum default number of processes';
$string['defaultexetime'] = 'Maximum default execution time';
$string['defaultfilesize'] = 'Default maximum upload file size';
$string['defaultresourcelimits'] = 'Default execution resources limits';
$string['defaultscriptforlang'] = 'Default script for language {$a->pln} ({$a->origin})';
$string['defaultvalue'] = 'Default ({$a})';
$string['delete'] = 'Delete';
$string['delete_file_fq'] = "delete '{\$a}' file?";
$string['delete_file_q'] = 'Delete file?';
$string['deleteallsubmissions'] = 'Delete all submissions';
$string['deletefile'] = 'Delete file';
$string['depends_on_https'] = 'Use ws or wss depending on if using http or https';
$string['description'] = 'Description';
$string['determinedfromrequiredfiles'] = 'determined from required files';
$string['diff'] = 'diff';
$string['directory_not_renamed'] = 'Directory \'{$a}\' has not been renamed';
$string['disabled'] = 'Disabled';
$string['discard_submission_period'] = 'Discard submission period';
$string['discard_submission_period_description'] = 'For each student and assignment, the system tries to discard submissions. The system keep the last one and at least a submission for every period';
$string['dograde'] = 'Save grade';
$string['donotshowagain'] = 'Disable these messages for the current page';
$string['download'] = 'Download';
$string['downloadallsubmissions'] = 'Download all submissions';
$string['downloadreportsubmissions'] = 'Number of submissions: {$a}';
$string['downloadreportusers'] = 'Number of users: {$a}';
$string['downloadsafeexambrowser'] = 'Download Safe Exam Browser';
$string['downloadsebconfig'] = 'Download Safe Exam Browser configuration';
$string['downloadsubmissions'] = 'Download submissions';
$string['duedate'] = 'Due date';
$string['dueevent'] = '{$a} submission is due';
$string['dueeventaction'] = 'Develop/submit';
$string['edit'] = 'Edit';
$string['editing'] = 'Editing';
$string['editor'] = 'Editor';
$string['editortheme'] = 'Editor theme';
$string['enableaudiocontrol'] = 'Enable audio controls';
$string['enablesebsession'] = 'Use unique SEB configuration per user';
$string['error:diffcalculation'] = 'Could not compare the files.';
$string['error:executionresultmissing'] = 'The execution server did not return a result.';
$string['error:groupaccess'] = 'Access not allowed for this group.';
$string['error:inconsistency'] = "Inconsistency found '{\$a}'";
$string['error:invalidevaluator'] = 'Invalid vplevaluator plugin ({$a}): disabled or missing';
$string['error:invalidfile'] = 'Invalid file ({$a})';
$string['error:invalidnumericgrade'] = 'Invalid numeric grade: {$a}';
$string['error:processnotfound'] = 'Execution process not found.';
$string['error:processwithoutsubmission'] = 'The execution process is not associated with a submission.';
$string['error:recordnotdeleted'] = "Record not deleted '{\$a}'";
$string['error:recordnotinserted'] = "Record not inserted '{\$a}'";
$string['error:recordnotupdated'] = "Record not updated '{\$a}'";
$string['error:recursivedefinition'] = "Recursive basedon VPL definition";
$string['error:requestlengthmismatch'] = 'The request body length does not match Content-Length'
    . ' (expected {$a->expected} bytes, received {$a->actual}).';
$string['error:savingevaluatorsettings'] = 'Error saving evaluator settings';
$string['error:submissionactivitymismatch'] = 'The submission does not belong to this activity.';
$string['error:submissionnotfound'] = 'Submission record not found: {$a}.';
$string['error:submissionusermismatch'] = 'The submission does not belong to the selected user.';
$string['error:uninstalling'] = 'Error uninstalling VPL. All data may have not been deleted';
$string['error:zipentrymissing'] = 'Warning: file "{$a}" does not exist.';
$string['error:zipentrywrite'] = 'Could not add file "{$a->source}" to the ZIP archive as "{$a->entry}": {$a->reason}';
$string['error:zipnotfound'] = 'ZIP file not found';
$string['evaluate'] = 'Evaluate';
$string['evaluate_help'] = 'Allows students to evaluate their submission automatically. Teachers can evaluate submissions even when this option is disabled. A submission must contain at least one file to be evaluated.';
$string['evaluatenofiles'] = 'A submission must contain at least one file to be evaluated.';
$string['evaluateonsubmission'] = 'Evaluate upon files submission';
$string['evaluateonsubmission_help'] = 'If set to Yes, performs an evaluation upon files submission via the "Submission" tab. This does not affect submissions via the "Edit" tab.';
$string['evaluating'] = 'Evaluating';
$string['evaluation'] = 'Evaluation';
$string['evaluation_mode'] = 'Evaluation mode';
$string['evaluation_mode:default'] = 'Evaluate in terminal mode (default)';
$string['evaluation_mode:textingui'] = 'Evaluate in GUI mode';
$string['evaluation_mode_help'] = 'Evaluation mode for this activity.<br>
<b>Default</b>: Evaluate in terminal mode (original behaviour).<br>
<b>Text in GUI</b>: Evaluate program in GUI mode.<br>
<b>Note</b>: Custom scripts can ignore this setting.<br>';
$string['evaluator'] = 'Evaluator';
$string['evaluator_help'] = 'Select here the evaluator framework to use in this activity.<br>Use default for original BIOTES evaluator.<br>Use GIOTES for the new evaluator framework compatible with the default.<br>Custom script indicates that the default script has been customized.<br>';
$string['eventsebaccessdenied'] = 'SEB access denied';
$string['eventsebwrongkey'] = 'SEB wrong key';
$string['examples'] = 'Examples';
$string['execution'] = 'Execution';
$string['execution_connection_failed'] = 'Connection to execution server failed';
$string['execution_connection_failed_help'] = '<p><strong>Warning:</strong> Your browser could not connect directly to the execution server.</p>
<p>Click the server link(s) below to diagnose the problem:</p>
<ul>
<li>If you see a certificate warning, the execution server certificate is not trusted by your browser. At your own risk, you can accept the certificate and retry your action.</li>
<li>If the page does not load, the connection from your browser to the execution server may be blocked by a firewall or network configuration.</li>
</ul>
<p>Contact your server or network administrator to ensure that the execution server is reachable and has a trusted certificate.</p>';
$string['executionfiles'] = 'Execution files';
$string['executionfiles_help'] = '<p>Here you set the files that are needed to prepare the execution,
debug or assessment of a submission. This includes scripting files, program test files and data files.</p>
<p>If you don\'t set script files for run or debug submissions, the system
will resolve the language you use (based on file name extensions) and use a
predefined script.';
$string['executionoptions'] = 'Execution options';
$string['executionoptions_help'] = '<p>Various execution options are set in this page</p>
<ul>
<li><b>Based on</b>: sets other VPL instance from which some features are imported:
<ul><li>Execution files (concatenating the predefined scripting files)</li>
<li>Limits for the execution resources.</li>
<li>Variations, that are concatenating to generate multivariations.</li>
<li>Maximum length for each file to be uploaded with the submission</li>
</ul>
</li>
<li><b>Run</b>, <b>Debug</b> and <b>Evaluate</b>: must be set to \'Yes\' if the corresponding action can be executed when editing the submission. This affects to the students only, users with  capability of grading can always execute these actions.</li>
<li><b>Evaluate upon files submission</b>: the submission is evaluated automatically when it is uploaded.</li>
<li><b>Automatic grading</b>: if the evaluation result includes grading codes, they are used to set the grade automatically.</li>
</ul>';
$string['expressionsallowed'] = 'Allowed URL expressions';
$string['expressionsblocked'] = 'Blocked URL expressions';
$string['file'] = 'File';
$string['fileNotChanged'] = 'File has not changed';
$string['file_name'] = 'File name';
$string['fileadded'] = "The '{\$a}' file has been added";
$string['filedeleted'] = "The '{\$a}' file has been deleted";
$string['filelist'] = "File list";
$string['filenotadded'] = 'File has not been added';
$string['filenotdeleted'] = 'The \'{$a}\' file has NOT been deleted';
$string['filenotrenamed'] = 'The \'{$a}\' file has NOT been renamed';
$string['filerenamed'] = "The '{\$a->from}' file has been renamed to '{\$a->to}'";
$string['filesChangedNotSaved'] = 'Files have changed but they have not been saved';
$string['filesNotChanged'] = 'Files have not changed';
$string['filestoscan'] = 'Files to scan';
$string['fileupdated'] = "The '{\$a}' file has been updated";
$string['filterembeddedcontent'] = 'Filter embedded content';
$string['finalreduction'] = 'Final reduction';
$string['finalreduction_help'] = '<b>FR [NE/FE R]</b><br>
<b>FR</b> Final grade reduction.<br>
<b>NE</b> Automatic evaluations requested by the student.<br>
<b>FE</b> Free evaluations allowed.<br>
<b>R</b> Grade reduction by evaluation. If it is a percent, it is applied over previous result.<br>';
$string['find'] = "Find";
$string['find_replace'] = 'Find/Replace';
$string['fixinggroupsubmissions'] = 'Repairing submissions with no group or with data from before version 3.3.';
$string['fontsize'] = 'Font size';
$string['freeevaluations'] = 'Free evaluations';
$string['freeevaluations_help'] = 'Number of automatic evaluations that do not reduce final score';
$string['fromthisvpl'] = 'From this VPL ({$a})';
$string['fromvpl'] = 'From VPL {$a}';
$string['fulldescription'] = 'Full description';
$string['fulldescription_help'] = '<p>You must write here a full description for the activity.</p>
<p>If you don\'t write anything here, the short description is shown instead.</p>
<p>If you want to evaluate automatically, the interfaces for the assignments must be detailed and non-ambiguous.</p>';
$string['fullscreen'] = 'Fullscreen';
$string['functions'] = 'Functions';
$string['generatedshebang'] = 'Generated because there was no specified shell';
$string['getjails'] = 'Get execution servers';
$string['gradeandnext'] = 'Save & next';
$string['graded'] = 'Graded';
$string['gradedbyuser'] = 'Graded by user';
$string['gradedon'] = "Evaluated on";
$string['gradedonby'] = 'Reviewed on {$a->date} by {$a->gradername}';
$string['gradeitem:submissions'] = 'Submissions';
$string['gradenotremoved'] = 'The grade has NOT been removed. Check activity config in the gradebook.';
$string['gradenotsaved'] = 'The grade has NOT been saved. Check activity config in the gradebook.';
$string['gradeoptions'] = 'Grade options';
$string['grader'] = "Evaluator";
$string['gradercomments'] = 'Assessment report';
$string['graderemoved'] = 'The grade has been removed';
$string['gradesaved'] = 'Grade saved';
$string['gradesaved_redirect'] = 'Grade saved. This page should redirect automatically.';
$string['groupwork'] = 'Group work';
$string['importfromlastgradedsub'] = 'Import from last graded submission';
$string['importfromlastmgradedsub'] = 'Import from last manually graded submission';
$string['importgrade'] = 'Import grade and comments';
$string['importgrade_help'] = 'Import grade, comments and (if applicable) advanced grading from a previously graded submission.<br>
This action will only fill the form, no data will be submitted.';
$string['inconsistentgroup'] = 'You are not member of only one group (0 or >1)';
$string['incorrect_directory_name'] = 'Incorrect directory name';
$string['incorrect_file_name'] = 'Incorrect file name';
$string['indicator:cognitivedepth'] = 'VPL cognitive';
$string['indicator:cognitivedepth_help'] = 'This indicator is based on the cognitive depth reached by the student in a VPL activity.';
$string['indicator:socialbreadth'] = 'VPL social';
$string['indicator:socialbreadth_help'] = 'This indicator is based on the social breadth reached by the student in a VPL activity.';
$string['individualwork'] = 'Individual work';
$string['inheritancechain'] = 'Inheritance chain:';
$string['inheritvalue'] = 'Inherit ({$a})';
$string['inputoutput'] = 'Input/Output';
$string['instanceselection'] = 'VPL selection';
$string['intermediate'] = 'Intermediate';
$string['invalidlanguage'] = 'Only configured language servers may be started.';
$string['isexample'] = 'Example';
$string['isexample_help'] = 'This activity acts as an example, allowing students to run and debug the example files, but not to submit.';
$string['jail_server_badurl'] = 'Bad URL format for execution server: "{$a}"';
$string['jail_server_isopen'] = 'Security warning: Use URLPATH to prevent unauthorized public access to the execution server: "{$a}"';
$string['jail_server_isprivate'] = 'Warning: The server "{$a}" is in a private network and cannot be reached from external networks.';
$string['jail_server_usinghttp'] = 'Security warning: Don\'t use HTTP. Use HTTPS to prevent transmitted data from being exposed, which could compromise the execution server: "{$a}"';
$string['jail_servers'] = 'Execution servers list';
$string['jail_servers_config'] = 'Execution servers config';
$string['jail_servers_description'] = 'Enter one execution server per line. Use trusted HTTPS servers.';
$string['jailerroremptyresponse'] = 'Empty response from jail server';
$string['jailerrorhttpclient'] = 'HTTP Status Code: {$a} - Client Error';
$string['jailerrorhttpnotfound'] = 'HTTP Status Code: {$a} - Bad URLPATH?';
$string['jailerrorhttpresponse'] = 'HTTP error {$a}';
$string['jailerrorhttpserver'] = 'HTTP Status Code: {$a} - Internal Jail Server Error';
$string['jailerrorhttpstatus'] = 'HTTP Status Code: {$a}';
$string['jailerrorjsonrpcfault'] = 'JSONRPC response is fault: {$a}';
$string['jailerrorjsonrpcid'] = 'JSONRPC response mismatch ID';
$string['jailerrorrequest'] = 'Request failed: {$a}';
$string['jailerrorxmlrpcfault'] = 'XML-RPC is fault: {$a}';
$string['jailerrorxmlrpcunsupported'] = 'Requires execution server version >= 3 or PHP with XML-RPC support';
$string['joinedfiles'] = 'Joined selected files';
$string['keepcurrentfile'] = 'Keep current file';
$string['keepfiles'] = 'Files to keep when running';
$string['keepfiles_help'] = '<p>Due to security issues, the files added as &quot;Execution files&quot; are deleted before running the file vpl_execution.</p>
If any of those files is needed during the execution (for example, to be used as test data), it must be marked here.';
$string['keybinding'] = 'Key binding';
$string['keyboard'] = 'Keyboard';
$string['kioskmode'] = 'Kiosk mode';
$string['kioskmode_createdesktop'] = 'Create new desktop';
$string['kioskmode_disableexplorer'] = 'Disable Explorer Shell';
$string['kioskmode_none'] = 'None (for debugging only)';
$string['kioskmode_notset'] = 'Not set';
$string['lasterror'] = 'Last error info';
$string['lasterrordate'] = 'Last error date';
$string['launchsafeexambrowser'] = 'Launch Safe Exam Browser';
$string['linkquitseb'] = 'Quit link';
$string['listofcomments'] = 'List of comments';
$string['lists'] = 'Lists';
$string['listsimilarity'] = 'List of similarities found';
$string['listwatermarks'] = 'Watermarks list';
$string['liveautocompletion'] = 'Live autocompletion';
$string['load'] = 'Load';
$string['loading'] = 'Loading';
$string['local_jail_servers'] = 'Local execution servers';
$string['local_jail_servers_help'] = '<p>Here you can set the local execution servers added for this activity and those
that are based on it.</p>
<p>Enter the full URL of a server on each line. You can use blank lines
and comments starting the line with "#".</p>
<p>This activity will use as execution server list: the servers set here
plus the server list set in the "based on" activity
plus the list of common execution servers.
If you want to prevent this activity and derived ones
from using other servers, then you have to add a line
containing "end_of_jails" at the end of the server list.
</p>';
$string['ls:averageresponsetime'] = 'Average response time';
$string['ls:bytesreceived'] = 'Bytes received';
$string['ls:bytessent'] = 'Bytes sent';
$string['ls:clientrequests'] = 'Client requests / server responses';
$string['ls:cmcodeaction'] = 'Code action';
$string['ls:cmdefinition'] = 'Go to definition';
$string['ls:cmformat'] = 'Format document';
$string['ls:cmformatrange'] = 'Format selected range';
$string['ls:cmimplementation'] = 'Go to implementation';
$string['ls:cmreferences'] = 'Go to references';
$string['ls:cmrename'] = 'Rename symbol';
$string['ls:notifications'] = 'Notifications';
$string['ls:runningtime'] = 'Running time';
$string['ls:sentreceived'] = 'sent / received';
$string['ls:serverrequests'] = 'Server requests / client responses';
$string['ls:statistics'] = '{$a} Language Server statistics';
$string['ls:waittime'] = 'Cumulative response wait time';
$string['manualgrading'] = 'Manual grading';
$string['math'] = 'Math';
$string['maxexefilesize'] = 'Maximum execution file size';
$string['maxexememory'] = 'Maximum memory used';
$string['maxexeprocesses'] = 'Maximum number of processes';
$string['maxexetime'] = 'Maximum execution time';
$string['maxfiles'] = 'Maximum number of files';
$string['maxfilesexceeded'] = 'Maximum number of files exceeded';
$string['maxfilesize'] = 'Maximum upload file size';
$string['maxfilesizeexceeded'] = 'Maximum file size exceeded';
$string['maximumperiod'] = 'Maximum period {$a}';
$string['maxpostsizeexceeded'] = 'Maximum server post size exceeded. Please, remove files or reduce files size';
$string['maxresourcelimits'] = 'Maximum execution resources limits';
$string['maxsimilarityoutput'] = 'Maximum output by similarity';
$string['menucheck_jail_servers'] = 'Check execution servers';
$string['menuexecutionfiles'] = 'Execution files';
$string['menuexecutionoptions'] = 'Options';
$string['menukeepfiles'] = 'Files to keep';
$string['menulocal_jail_servers'] = 'Local execution servers';
$string['menuresourcelimits'] = 'Resources limits';
$string['merge'] = 'Merge grade';
$string['merge_help'] = 'Merge current proposed grade (from execution) and advanced grading grid grade.
<p>
This will set the grade to
&lt;proposed&nbsp;grade&gt; - &lt;max&nbsp;grid&nbsp;points&gt; * (&lt;proposed&nbsp;grade&gt;/&lt;max&nbsp;vpl&nbsp;grade&gt;) + &lt;grid&nbsp;points&gt;.<br>
More simply, it ponderates grid points based on current proposed grade: a student with 100% points will need all grid points to keep 100% points;
a student with 0 points will end up with all obtained grid points as their grade.
</p>
<p>
Advanced grid grade is computed as the total of grid points, reduced by comments. Syntax for grade reduction is <pre>-&nbsp;Text&nbsp;(-points)</pre> (one line by reduction).
</p>';
$string['message::bad_jailserver'] = 'Not used due server software update required. Contact your system administrator';
$string['message::body_footer_bad_jailservers'] = '
To download the latest version of the VPL-Jail-System,
visit the VPL for Moodle home page and navigate to the "Download" section.
Remember to use the parameters URLPATH and/or TASK_ONLY_FROM
to enhance your security settings as recommended.

To locate activities using local VPL Jail servers,
search in the field jailservers of the table {prefix}vpl.
';
$string['message::body_header_bad_jailservers'] = '
The VPL Jail servers in the following list
**urgently** need to update the VPL-Jail-System software:';
$string['message::subject_bad_jailservers'] = 'Important Report of the VPL Plugin in Moodle on the \'{$a}\' Server';
$string['messageprovider:bad_jailservers'] = 'Report VPL Jail Servers';
$string['minsimlevel'] = 'Minimum similarity level to show';
$string['moduleconfigtitle'] = 'VPL Module Config';
$string['modulename'] = 'Virtual programming lab';
$string['modulename_help'] = '<p>VPL is an activity module for Moodle that manages programming assignments and whose salient features are:
</p>
<ul>
<li>Enable to edit the programs source code in the browser</li>
<li>Students can run interactively programs in the browser</li>
<li>You can run tests to review the programs.</li>
<li>Allows searching for similarity between files.</li>
<li>Allows setting editing restrictions and avoiding external text pasting.</li>
</ul>
<p><a href="http://vpl.dis.ulpgc.es">Virtual Programming lab Home Page</a></p>';
$string['modulename_link'] = 'mod/vpl/view';
$string['modulenameplural'] = 'Virtual programming labs';
$string['multidelete'] = 'Multiple delete';
$string['muteonstartup'] = 'Mute on startup';
$string['nevaluations'] = '{$a} automatic evaluations done';
$string['new'] = 'New';
$string['new_file_name'] = 'New file name';
$string['next'] = 'Next';
$string['nojailavailable'] = 'No execution server available';
$string['noright'] = 'You don\'t have right to access';
$string['nosubmission'] = 'No submission';
$string['nosuchsubmission'] = 'No such submission';
$string['notexecuted'] = 'Not executed';
$string['notgraded'] = 'Not graded';
$string['notsaved'] = 'Not saved';
$string['novpls'] = 'No virtual programming lab defined';
$string['nowatermark'] = 'Own watermarks {$a}';
$string['nsubmissions'] = '{$a} submissions';
$string['numcluster'] = 'Cluster {$a}';
$string['open'] = 'Open';
$string['open_browser'] = 'Open in browser';
$string['open_private_browser'] = 'Open in private browser';
$string['operatorsvalues'] = 'Operators/Values';
$string['opnotallowfromclient'] = 'Action not allowed from this machine';
$string['options'] = 'Options';
$string['optionsnotsaved'] = 'Options have not been saved';
$string['optionssaved'] = 'Options have been saved';
$string['origin'] = 'Origin';
$string['othersources'] = 'Other sources to add to the scan';
$string['outofmemory'] = 'Out of memory';
$string['override'] = 'Override';
$string['override_help'] = 'If "Override" is checked, this setting will be overridden with selected value for affected users.';
$string['override_options'] = 'Override options';
$string['override_users'] = 'Affected users';
$string['override_users_help'] = 'One user/group can only be affected to one override set.<br>
If a user is affected to one set and one group he is a member of is affected to another, then by-user affectation prevails.<br>
If a user is a member of several groups affected to several sets, the first one in the table prevails.';
$string['overridefor'] = '{$a->base} is due for {$a->for}';
$string['overrideforgroup'] = '{$a->base} is due for members of {$a->for}';
$string['overriden'] = 'Overridden';
$string['overrides'] = 'Overrides';
$string['overrides_help'] = 'A set of settings can be overridden for an activity. These settings will override activity settings for affected users and groups.';
$string['overridesummary'] = 'There are {$a->noverrides} setting overrides affecting {$a->nuseroverrides} users and {$a->ngroupoverrides} groups.';
$string['paste'] = 'Paste';
$string['pause'] = 'Pause';
$string['pluginadministration'] = 'VPL administration';
$string['pluginname'] = 'Virtual programming lab';
$string['pluginnotfound'] = 'VPL subplugin not found or incorrectly defined: {$a}';
$string['preferences'] = 'Preferences';
$string['preventsebsimultaneoussessions'] = 'Prevent simultaneous SEB sessions';
$string['previoussubmissionslist'] = 'Previous submissions list';
$string['print'] = 'Print';
$string['privacy:metadata:vpl'] = 'Information of the activity';
$string['privacy:metadata:vpl:course'] = 'Course id';
$string['privacy:metadata:vpl:duedate'] = 'Due date of the activity';
$string['privacy:metadata:vpl:freeevaluations'] = 'Number of free automatic evaluations (without penalization)';
$string['privacy:metadata:vpl:grade'] = 'Activity grade';
$string['privacy:metadata:vpl:id'] = 'Activity identification number';
$string['privacy:metadata:vpl:name'] = 'Activity name';
$string['privacy:metadata:vpl:reductionbyevaluation'] = 'Penalization on the mark for each student request of automatic evaluation';
$string['privacy:metadata:vpl:shortdescription'] = 'Activity short description';
$string['privacy:metadata:vpl:startdate'] = 'Start date of the activity';
$string['privacy:metadata:vpl_assigned_overrides'] = 'Information of the activity settings overrides assigned, if any';
$string['privacy:metadata:vpl_assigned_overrides:overrideid'] = 'Assigned override id';
$string['privacy:metadata:vpl_assigned_overrides:userid'] = 'User DB id';
$string['privacy:metadata:vpl_assigned_overrides:vplid'] = 'VPL DB id';
$string['privacy:metadata:vpl_assigned_variations'] = 'Information of the activity variation assigned, if any';
$string['privacy:metadata:vpl_assigned_variations:description'] = 'Description of the assigned variation';
$string['privacy:metadata:vpl_assigned_variations:userid'] = 'User DB id.';
$string['privacy:metadata:vpl_assigned_variations:vplid'] = 'VPL DB id';
$string['privacy:metadata:vpl_ide_preferences'] = 'The user preferences for the IDE interface: theme, fontsize, etc.';
$string['privacy:metadata:vpl_jailserver'] = 'VPL sends files and execution metadata, including the Moodle user ID when available, to configured external execution servers to run, debug or evaluate code. Sending the full name and email address depends on the site policy and, if delegated, the activity setting.';
$string['privacy:metadata:vpl_jailserver:email'] = 'The email address of the user whose work is being executed.';
$string['privacy:metadata:vpl_jailserver:files'] = 'Submitted source files and other files needed for execution, such as scripts and tests.';
$string['privacy:metadata:vpl_jailserver:fullname'] = 'The full name of the user whose work is being executed.';
$string['privacy:metadata:vpl_jailserver:group'] = 'The Moodle group ID and name for group work.';
$string['privacy:metadata:vpl_jailserver:userid'] = 'The Moodle ID of the user whose work is being executed.';
$string['privacy:metadata:vpl_running_processes'] = 'Information of user\'s running processes on this activity';
$string['privacy:metadata:vpl_running_processes:server'] = 'Server that runs the task';
$string['privacy:metadata:vpl_running_processes:starttime'] = 'Date the task starts running';
$string['privacy:metadata:vpl_running_processes:userid'] = 'User DB id.';
$string['privacy:metadata:vpl_running_processes:vplid'] = 'VPL DB id';
$string['privacy:metadata:vpl_seb'] = 'Safe Exam Browser settings for a VPL activity.';
$string['privacy:metadata:vpl_seb:activateurlfiltering'] = 'Whether URL filtering is enabled.';
$string['privacy:metadata:vpl_seb:allowcapturecamera'] = 'Whether the browser may access the camera.';
$string['privacy:metadata:vpl_seb:allowcapturemicrophone'] = 'Whether the browser may access the microphone.';
$string['privacy:metadata:vpl_seb:allowreloadinexam'] = 'Whether reloading is allowed during the exam.';
$string['privacy:metadata:vpl_seb:allowspellchecking'] = 'Whether spell checking is enabled.';
$string['privacy:metadata:vpl_seb:allowuserquitseb'] = 'Whether the user is allowed to quit Safe Exam Browser.';
$string['privacy:metadata:vpl_seb:enableaudiocontrol'] = 'Whether the audio controls are enabled.';
$string['privacy:metadata:vpl_seb:enablesebsession'] = 'Whether unique SEB configurations per session are enabled.';
$string['privacy:metadata:vpl_seb:expressionsallowed'] = 'The allowed URL expressions.';
$string['privacy:metadata:vpl_seb:expressionsblocked'] = 'The blocked URL expressions.';
$string['privacy:metadata:vpl_seb:filterembeddedcontent'] = 'Whether embedded content is filtered.';
$string['privacy:metadata:vpl_seb:kioskmode'] = 'The Windows kiosk mode used by Safe Exam Browser.';
$string['privacy:metadata:vpl_seb:linkquitseb'] = 'The URL used to quit Safe Exam Browser.';
$string['privacy:metadata:vpl_seb:muteonstartup'] = 'Whether the audio is muted on startup.';
$string['privacy:metadata:vpl_seb:preventsebsimultaneoussessions'] = 'Whether simultaneous SEB sessions are prevented.';
$string['privacy:metadata:vpl_seb:quitpassword'] = 'The password required to quit Safe Exam Browser.';
$string['privacy:metadata:vpl_seb:regexallowed'] = 'The allowed URL regular expressions.';
$string['privacy:metadata:vpl_seb:regexblocked'] = 'The blocked URL regular expressions.';
$string['privacy:metadata:vpl_seb:sebservicepolicy'] = 'The policy for requiring the Safe Exam Browser Windows Service.';
$string['privacy:metadata:vpl_seb:sebteacherpassword'] = 'Teacher password for SEB session exceptions.';
$string['privacy:metadata:vpl_seb:showkeyboardlayout'] = 'Whether the keyboard layout is shown.';
$string['privacy:metadata:vpl_seb:showreloadbutton'] = 'Whether the reload button is shown.';
$string['privacy:metadata:vpl_seb:showsebdownloadlink'] = 'Whether the Safe Exam Browser download button is shown.';
$string['privacy:metadata:vpl_seb:showsebtaskbar'] = 'Whether the Safe Exam Browser task bar is shown.';
$string['privacy:metadata:vpl_seb:showtime'] = 'Whether the time is shown.';
$string['privacy:metadata:vpl_seb:showwificontrol'] = 'Whether the Wi-Fi control is shown.';
$string['privacy:metadata:vpl_seb:timecreated'] = 'The date the settings were created.';
$string['privacy:metadata:vpl_seb:timemodified'] = 'The date the settings were last modified.';
$string['privacy:metadata:vpl_seb:userconfirmquit'] = 'Whether the user must confirm quitting.';
$string['privacy:metadata:vpl_seb:usermodified'] = 'The id of the user that last modified the settings.';
$string['privacy:metadata:vpl_seb:vplid'] = 'The VPL activity id.';
$string['privacy:metadata:vpl_submissions'] = 'Information on the attempts/submissions and on its evaluation';
$string['privacy:metadata:vpl_submissions:dategraded'] = 'Date and time of the evaluation of the submission';
$string['privacy:metadata:vpl_submissions:datesubmitted'] = 'Date and time of submission';
$string['privacy:metadata:vpl_submissions:debug_count'] = 'Number of times the submission has been debugged';
$string['privacy:metadata:vpl_submissions:grade'] = 'The mark for this submission. This value may not match the value in the grade book.';
$string['privacy:metadata:vpl_submissions:gradercomments'] = 'Comments of the grader about this submission';
$string['privacy:metadata:vpl_submissions:graderid'] = 'grader user DB id';
$string['privacy:metadata:vpl_submissions:groupid'] = 'Group DB id';
$string['privacy:metadata:vpl_submissions:nevaluations'] = 'Number of requested automatic evaluation by the student until this submission';
$string['privacy:metadata:vpl_submissions:run_count'] = 'Number of times the submission has been run';
$string['privacy:metadata:vpl_submissions:save_count'] = 'Number of times the submission has been saved';
$string['privacy:metadata:vpl_submissions:studentcomments'] = 'Comments written by the student about the submission';
$string['privacy:metadata:vpl_submissions:userid'] = 'User DB id';
$string['privacy:overridepath'] = 'assigned_override';
$string['privacy:runningprocesspath'] = 'running_process_{$a}';
$string['privacy:submissionpath'] = 'submission_{$a}';
$string['privacy:variationpath'] = 'assigned_variation';
$string['proposedgrade'] = 'Proposed grade: {$a}';
$string['proxy'] = 'proxy';
$string['proxy_description'] = 'Proxy from Moodle to execution servers';
$string['quitpassword'] = 'Quit password';
$string['readonly'] = 'Read only';
$string['redo'] = 'Redo';
$string['reductionbyevaluation'] = "Reduction by automatic evaluation";
$string['reductionbyevaluation_help'] = "Reduce final score by a value or percentage for each automatic evaluation requested by the student";
$string['references'] = 'References';
$string['referencesto'] = 'References to <em>{$a}</em>';
$string['regexallowed'] = 'Allowed URL regular expression';
$string['regexblocked'] = 'Blocked URL regular expression';
$string['regularscreen'] = 'Regular screen';
$string['removeallsubmissions'] = 'Remove all submissions and grades';
$string['removeallsubmissions_help'] = 'Remove all submissions and grades in all VPL activities in the selected course';
$string['removebreakpoint'] = 'Remove breakpoint';
$string['removegrade'] = 'Remove grade';
$string['removegroupoverrides'] = 'Remove group assigned overrides';
$string['removegroupoverrides_help'] = 'Remove all group assigned overrides, override definitions not deleted';
$string['removeoverrides'] = 'Remove all overrides';
$string['removeoverrides_help'] = 'Remove all overrides in all VPL activities in the selected course';
$string['removeuseroverrides'] = 'Remove user assigned overrides';
$string['removeuseroverrides_help'] = 'Remove all user assigned overrides, override definitions not deleted';
$string['rename'] = 'Rename';
$string['rename_directory'] = 'Rename directory';
$string['rename_file'] = 'Rename file';
$string['renameuploadedfile'] = 'Rename uploaded file';
$string['replace_find'] = 'Replace/Find';
$string['replacefile'] = 'Replace contents';
$string['replacenewer'] = "A newer version was already saved.\nDo you want to replace the newer version with this one?";
$string['requestedfiles'] = 'Requested files';
$string['requestedfiles_help'] = '<p>Here you set names and its initial content up for the requested files to the max number of files that was set in the basic description of the activity.</p>
<p>If you don\'t set names for whole number of files, the unnamed files are optional and can have any name.</p>
<p>You also can add contents to the requested files, so these contents will be available the first time that they will be opened with the editor, if no previous submission exists.</p>';
$string['requirednet'] = 'Require network address';
$string['requirednet_bad'] = 'Your IP address {$a} <b>does not allow</b> students to <b>access</b>';
$string['requirednet_help'] = 'VPL access may restrict students access from particular subnets on the LAN or Internet by specifying a comma-separated list of partial or full IP address numbers. This can be useful to ensure that only students in a certain location can access the VPL.';
$string['requirednet_pass'] = 'Your IP address {$a} <b>allows</b> students to <b>access</b>';
$string['requiredpassword'] = 'A password is required';
$string['reset'] = 'Reset VPL activities';
$string['resetfiles'] = 'Reset files';
$string['resetvpl'] = 'Reset VPL submissions in {$a}';
$string['resourcelimits'] = 'Resources limits';
$string['resourcelimits_help'] = '<p>You can set limits for the execution time, the memory used, the execution files sizes and the number of processes to be executed simultaneously.</p>
<p>These limits are used when running the scripting files vpl_run.sh, vpl_debug.sh and vpl_evaluate.sh and the file vpl_execution built by them.</p>
<p>If this activity is based on other activity, the limits can be affected by those set in the base activity and its ancestors or in the global configuration of the module.</p>';
$string['restrictededitor'] = 'Disable external file upload, paste and drop external content';
$string['resume'] = 'Resume';
$string['retrieve'] = 'Retrieve results';
$string['returntoownactivity'] = 'Return to own activity';
$string['run'] = 'Run';
$string['run_help'] = 'Allows students to run their code in the editor. Teachers can always run any submission.';
$string['run_mode'] = 'Run mode';
$string['run_mode:default'] = 'Autodetect run mode (default)';
$string['run_mode:gui'] = 'Run in a graphical terminal';
$string['run_mode:text'] = 'Run in a text terminal';
$string['run_mode:textingui'] = 'Run text app in a graphical terminal';
$string['run_mode:webapp'] = 'Run as a web application';
$string['run_mode_help'] = 'Select run mode for this activity.<br>
<b>Default</b>: Run using autodetect (original behaviour).
In this mode use @vpl_run_[text|gui|webapp|textingui]_mode inside comment at the start of a code file to select run mode.<br>
<b>Text</b>: Run in a text terminal (no GUI).<br>
<b>GUI</b>: Run in a graphical terminal (GUI).<br>
<b>Webapp</b>: Run as a web application (no terminal).<br>
<b>Text in GUI</b>: Run text app in a graphical terminal (GUI).<br>
<b>Note</b>: All modes are not available for all languages.<br>
Custom scripts can ignore this setting.<br>';
$string['running'] = 'Running';
$string['runscript'] = 'Run script';
$string['runscript_help'] = 'Select the run script to use in this activity.<br>Customized indicates that the run script has been set with a custom script.';
$string['save'] = 'Save';
$string['savecontinue'] = 'Save and continue';
$string['saved'] = 'Saved';
$string['savedfile'] = "The '{\$a}' file has been saved";
$string['saveforotheruser'] = "You are saving a submission for other user, are you sure?";
$string['saveoptions'] = 'Save options';
$string['saving'] = 'Saving';
$string['scanactivity'] = 'Activity';
$string['scandirectory'] = 'Directory';
$string['scanningdir'] = 'Scanning directory ...';
$string['scanoptions'] = 'Scan options';
$string['scanother'] = 'Scan similarities in added sources';
$string['scanzipfile'] = 'Zip file';
$string['search:activity'] = 'Virtual Programming Lab - activity information (name and description)';
$string['seb'] = 'Safe Exam Browser';
$string['seb_configuremanually'] = 'Yes - Configure manually';
$string['seb_useclientconfig'] = 'Yes - Use SEB client config';
$string['sebinvalidteacherpassword'] = 'The teacher password is not valid.';
$string['sebkeys'] = 'SEB exam Key/s';
$string['sebkeys_bad'] = 'Your SEB browser is <b>not using</b> the expected configuration';
$string['sebkeys_help'] = 'SEB exam key(s) (max 3) obtained from .seb file<br>The confiuration files are created using Seb Configuration Tool.<br>https://safeexambrowser.org';
$string['sebkeys_pass'] = 'Your SEB browser is <b>using</b> the expected configuration';
$string['sebrequired'] = 'Require the use of Safe Exam Browser';
$string['sebrequired_bad'] = 'It looks like you are <b>not using</b> SEB browser';
$string['sebrequired_help'] = 'If enabled, students can only access the VPL activity using the Safe Exam Browser.
The available options are:
* No <br/>Safe Exam Browser is not required to access.
* Yes - Configure manually <br/>You can configure Safe Exam Browser manually here.
* Yes - Use SEB client config <br/>No configurations of Safe Exam Browser are on the Moodle side.';
$string['sebrequired_pass'] = 'It looks like you are <b>using</b> SEB browser';
$string['sebserviceallow'] = 'Allow to use SEB without service';
$string['sebserviceignore'] = 'Ignore SEB Service';
$string['sebservicepolicy'] = 'SEB Service';
$string['sebservicerequire'] = 'Allow to use SEB only with service';
$string['sebservicewarn'] = 'Display warning when service is not running';
$string['sebsessionmismatch'] = 'SEB session does not match the expected one. Exit SEB and try again.';
$string['sebsessionsdelete'] = 'Delete current activity SEB sessions';
$string['sebsessionsdelete_help'] = 'If you delete the current activity SEB sessions, the SEB browsers associated with this activity will no longer be linked to the activity and
this will require students to start a new SEB session to access the activity without any multiple session password being needed.';
$string['sebsessionwarning'] = 'SEB sessions currently exist for this activity. Changing the SEB settings will be applied only to new sessions, not to existing ones.';
$string['sebsimultaneoussessionblocked'] = 'Another SEB session is already active for this activity. Enter the teacher password to replace it.';
$string['sebteacherpassword'] = 'Teacher password for SEB session exceptions';
$string['select_all'] = 'Select all';
$string['selectbreakpoint'] = 'Select breakpoint';
$string['senduserinfo'] = 'Send user name and email to execution servers';
$string['senduserinfo_always'] = 'Always';
$string['senduserinfo_help'] = 'If enabled, this activity sends the user\'s full name and email address to the execution server when running, debugging or evaluating code. The Moodle user ID is sent when available regardless of this setting.';
$string['senduserinfo_never'] = 'Never';
$string['senduserinfo_policy_description'] = 'Controls whether VPL sends the user\'s full name and email address to execution servers. If controlled by the teacher, each activity can opt in under Execution options. The Moodle user ID is sent when available regardless of this setting. Only enable sharing with trusted HTTPS execution servers.';
$string['senduserinfo_teacher'] = 'Controlled by the teacher';
$string['server'] = 'Server';
$string['serverexecutionerror'] = 'Server execution error';
$string['setbyexecutionoptions'] = 'set by execution options';
$string['shortcuts'] = 'Keyboard shortcuts';
$string['shortdescription'] = 'Short description';
$string['showinvisibles'] = 'Show invisibles';
$string['showkeyboardlayout'] = 'Show keyboard layout';
$string['showparentfiles'] = 'Show parent files';
$string['showreloadbutton'] = 'Show reload button';
$string['showsebdownloadlink'] = 'Show Safe Exam Browser download button';
$string['showsebtaskbar'] = 'Show SEB task bar';
$string['showtime'] = 'Show time';
$string['showwificontrol'] = 'Show Wi-Fi control';
$string['shrightpanel'] = 'Show/hide right panel';
$string['similarity'] = 'Similarity';
$string['similarto'] = 'Similar to';
$string['start'] = 'Start';
$string['startanimate'] = 'Start animate';
$string['startdate'] = 'Available from';
$string['starting'] = 'Starting';
$string['step'] = 'Step';
$string['stop'] = 'Stop';
$string['submission'] = 'Submission';
$string['submissionperiod'] = 'Submission period';
$string['submissionrestrictions'] = 'Submission restrictions';
$string['submissions'] = 'Submissions';
$string['submissions_graded_overview'] = '<b>{$a->name}</b>: {$a->ugcount} / {$a->subcount} ({$a->subpercent}%) / {$a->gradedcount} ({$a->gradedpercent}%) - {$a->notgradedcount} ({$a->notgradedpercent}%)';
$string['submissions_graded_overview_help'] = '[students or groups count]<br>
 / [submissions count] (% of students or groups with submissions)<br>
 / [graded count] (% of submissions graded)<br>
 - [not graded count] (% of submissions not graded)';
$string['submissions_graded_overview_short'] = '{$a->gradedcount} of {$a->subcount}';
$string['submissions_overview'] = '<b>{$a->name}</b>: {$a->ugcount} / {$a->subcount} ({$a->subpercent}%)';
$string['submissions_overview_help'] = 'students or groups count / submissions count (% of students or groups with submissions)';
$string['submissions_overview_short'] = '{$a->subcount} of {$a->ugcount}';
$string['submissionselection'] = 'Submission selection';
$string['submissionslist'] = 'Submissions list';
$string['submissionview'] = 'Submission view';
$string['submitarchive'] = 'Submit ZIP archive';
$string['submitfiles'] = 'Submit files individually';
$string['submitmethod'] = 'Submit method';
$string['submitmethod_default'] = 'Default submission method';
$string['submitmethod_default_auto'] = 'Automatic (based on maximum number of files)';
$string['submitmethod_default_description'] = 'Default submission method by default when students open the submission form:
"Automatic" selects individual files when the maximum number of files allowed is 3 or fewer, ZIP archive otherwise.
"Submit files individually" always by default file by file in one submission form.
"Submit ZIP archive" always by default ZIP submission.
Note: students can change the submission method in the submission form.
';
$string['submitmethod_help'] = 'Choose how to submit your files:
<ul>
<li><b>Submit files individually</b>: upload each file separately in the same form.</li>
<li><b>Submit ZIP archive</b>: upload a single ZIP file containing all the files.</li>
</ul>';
$string['submittedby'] = 'Submitted by {$a}';
$string['submittedon'] = 'Submitted on';
$string['submittedonp'] = 'Submitted on {$a}';
$string['subplugintype_vplevaluator'] = 'VPL submissions evaluator';
$string['subplugintype_vplevaluator_plural'] = 'VPL submissions evaluators';
$string['sureresetfiles'] = 'Do you want to lose all your work and reset the files to their original state?';
$string['terminal'] = 'Terminal';
$string['terminaltheme'] = 'Terminal theme';
$string['test'] = 'Test activity';
$string['testcases'] = 'Tests configuration';
$string['testcases_help'] = '<p>Here you configure the evaluator used for this activity.</p>';
$string['testcases_adv_help'] = 'This feature allows to run the student\'s program and check the output for a given input. Evaluation cases are defined in &quot;vpl_evaluate.cases&quot;. The file has the following format:
<ul>
<li> "<b>case</b> = case description": Marks the start of a test case definition.</li>
<li> "<b>input</b> = text": Can span several lines and ends when another instruction is encountered.</li>
<li> "<b>output</b> = text": Can span several lines and ends when another instruction is encountered. A case may define multiple correct outputs. Outputs have three different types:
<ul>
<li> <b>number</b>: defined as sequence of numbers (integers and floats). Only numbers in the output are checked, text is ignored. Floats are accepted within 0.01% of target.</li>
<li> <b>text</b>: defined as text without double quotes. Only words are checked and the other chars are ignored. Comparison is case-insensitive.</li>
<li> <b>exact text</b>: defined as text into double quotes. The exact match is used to test the output.</li>
</ul>
</li>
<li> "<b>grade reduction</b> = [value|percentage%]" : By default each error reduces a student\'s grade (starts with maxgrade) by (grade_range/number of cases). This instruction alters the reduction value or percentage.</li>
</ul>';
$string['text'] = 'Text';
$string['timeleft'] = 'Time left';
$string['timelimited'] = 'Time limited';
$string['timeout'] = 'Timeout';
$string['timeshift'] = 'Shifted dates in VPL by {$a}';
$string['timespent'] = 'Time spent';
$string['timespent_help'] = 'Time spent in this activity based on the saved versions<br>The bar graph shows the number of students per time range.';
$string['timeunlimited'] = 'Time unlimited';
$string['totalnumberoferrors'] = "Errors";
$string['undo'] = 'Undo';
$string['unexpected_file_name'] = "Incorrect file name: expected '{\$a->expected}' and found '{\$a->found}'";
$string['unsaved'] = 'Unsaved changes';
$string['unzipping'] = 'Unzipping ...';
$string['update'] = 'Update';
$string['updating'] = 'Updating';
$string['uploadfile'] = 'Upload file';
$string['use_xmlrpc'] = 'Use XML-RPC';
$string['use_xmlrpc_description'] = 'If set, the system will use the old XML-RPC protocol instead of JSON-RPC to communicate with the vpl-jail-servers. Set this option if you are using a vpl-jail-servers with a version previous to V3.0.0.';
$string['userconfirmquit'] = 'Ask user to confirm quitting';
$string['usevariations'] = 'Use variations';
$string['usewatermarks'] = 'Use watermarks';
$string['usewatermarks_description'] = 'Adds watermarks to student\'s files (only to supported languages)';
$string['variables'] = 'Variables';
$string['variation_n'] = 'Variation {$a}';
$string['variation_n_i'] = 'Variation {$a->number}: {$a->identification}';
$string['variation_options'] = 'Variation options';
$string['variations'] = 'Variations';
$string['variations_help'] = '<p>A set of variations can be defined for an activity. These variations are randomly assigned to the students.</p>
<p>Here you can indicate if this activity has variations, put a title for the set of variations, and to add the desired variations.</p>
<p>Each variation has an identification code and a description. The identification code is used by the <b>vpl_environment.sh</b> file to pass
the variation assigned to each student to the script files. The description, formatted in HTML, is shown to the students that have assigned
the corresponding variation.</p>';
$string['variations_unused'] = 'This activity has variations, but are disabled';
$string['variationtitle'] = 'Variation title';
$string['varidentification'] = 'Identification';
$string['visiblegrade'] = 'Visible';
$string['vpl'] = 'Virtual Programming Lab';
$string['vpl:addinstance'] = 'Add new vpl instances';
$string['vpl:editothersgrades'] = 'Edit grades done by other users';
$string['vpl:grade'] = 'Grade VPL assignment';
$string['vpl:manage'] = 'Manage VPL assignment';
$string['vpl:setjails'] = 'Set execution servers for particular VPL instances';
$string['vpl:similarity'] = 'Search VPL assignment similarity';
$string['vpl:submit'] = 'Submit VPL assignment';
$string['vpl:view'] = 'View full VPL assignment description';
$string['vpl_debug.sh'] = 'This script prepares the debugging';
$string['vpl_evaluate.cases'] = 'Test cases for evaluation';
$string['vpl_evaluate.sh'] = 'This script prepares the evaluation';
$string['vpl_run.sh'] = 'This script prepares the execution';
$string['webservice'] = 'Webservice';
$string['webservice_help'] = 'This webservice can be used to retrieve and submit files for VPL activities.';
$string['webserviceglobal'] = 'Global VPL webservice';
$string['webserviceglobal_help'] = 'The following personal token is permanent and can be used for any VPL across the platform, using the given webservice URL.';
$string['webservicelocal'] = 'Local VPL webservice';
$string['webservicelocal_help'] = 'The following personal token can only be used for this VPL. It is temporary, and will most likely be reset in the next 24 hours or upon session closing.';
$string['webserviceloginasnotice'] = 'You are logged in as another user. Their personal token with global access will not be displayed.';
$string['webservicetoken'] = 'Personal token:';
$string['webserviceurl'] = 'Webservice URL:';
$string['webserviceurlfull'] = 'Full URL:';
$string['webserviceurlpwdnotice'] = 'This VPL is protected by a password that is not given for security reasons. It should be added to the given URL as a parameter named "password".';
$string['webservicevplid'] = 'VPL ID:';
$string['websocket_protocol'] = 'WebSocket protocol';
$string['websocket_protocol_description'] = 'Type of WebSocket protocol (ws:// or wss://) used by the browser to connect to execution servers.';
$string['workingperiods'] = 'Working periods';
$string['worktype'] = 'Type of work';
