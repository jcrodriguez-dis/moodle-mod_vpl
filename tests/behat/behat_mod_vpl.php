<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Steps definitions for VPL activity.
 *
 * @package   mod_vpl
 * @category  test
 * @copyright 2021 Juan Carlos Rodríguez-del-Pino
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// NOTE: no MOODLE_INTERNAL test here, this file may be required by behat before including /config.php.

require_once(__DIR__ . '/../../../../lib/behat/behat_base.php');
require_once(__DIR__ . '/../../../../lib/behat/core_behat_file_helper.php');

use Behat\Gherkin\Node\TableNode;
use Behat\Mink\Exception\ExpectationException;

/**
 * VPL activity definitions.
 *
 * @package   mod_vpl
 * @category  test
 * @copyright 2021 Juan Carlos Rodríguez-del-Pino
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_mod_vpl extends behat_base {
    use core_behat_file_helper;

    /**
     * Create a VPL activity through the course activity chooser.
     *
     * @Given /^I add a VPL activity to course "([^"]+)" section "(\d+)" and fill the form with:$/
     * @param string $course Course full name.
     * @param string $section Section number.
     * @param TableNode $data Form fields and values.
     */
    public function i_add_a_vpl_activity_to_course_section(string $course, string $section, TableNode $data): void {
        $context = behat_context_helper::get('behat_course');
        if (method_exists($context, 'i_add_to_course_section_and_i_fill_the_form_with')) {
            $this->execute('behat_course::i_add_to_course_section_and_i_fill_the_form_with', ['vpl', $course, $section, $data]);
        } else {
            $activity = get_string('pluginname', 'mod_vpl');
            $this->execute('behat_course::i_add_to_section_and_i_fill_the_form_with', [$activity, $section, $data]);
        }
    }

    /**
     * Open the settings form for the VPL activity currently being viewed.
     *
     * @Given /^I open the VPL activity settings$/
     */
    public function i_open_the_vpl_activity_settings(): void {
        global $CFG;

        $query = [];
        parse_str((string) parse_url($this->getSession()->getCurrentUrl(), PHP_URL_QUERY), $query);
        if (empty($query['id'])) {
            throw new ExpectationException('The current page is not a VPL activity page.', $this->getSession());
        }
        $this->getSession()->visit(
            $CFG->wwwroot . '/course/modedit.php?update=' . rawurlencode($query['id'])
        );
    }

    /**
     * Choose the show action in the open activity action menu across Moodle versions.
     *
     * Moodle 4.3 places the action in an "Availability" submenu; other versions use "Show".
     *
     * @Given /^I choose the show action in the open VPL action menu$/
     */
    public function i_choose_the_show_action_in_the_open_vpl_action_menu(): void {
        $links = $this->getSession()->getPage()->findAll(
            'xpath',
            '//*[contains(concat(" ", normalize-space(@class), " "), " moodle-actionmenu ")]' .
                '//*[contains(concat(" ", normalize-space(@class), " "), " dropdown-menu ")]' .
                '//a[normalize-space(.)=' . behat_context_helper::escape(get_string('availability')) . ']'
        );
        $item = get_string('show');
        foreach ($links as $link) {
            if ($link->isVisible()) {
                $item = get_string('availability') . ' > ' . get_string('showoncoursepage');
                break;
            }
        }
        $this->execute('behat_action_menu::i_choose_in_the_open_action_menu', [$item]);
    }

    /**
     * Open a VPL administration page for the current activity.
     *
     * @Given /^I open the VPL "(Overrides)" administration page$/
     * @param string $page Page name.
     */
    public function i_open_the_vpl_administration_page(string $page): void {
        global $CFG;

        $paths = ['Overrides' => 'overrides.php'];
        if (!isset($paths[$page])) {
            throw new ExpectationException("Unknown VPL administration page '$page'.", $this->getSession());
        }
        $query = [];
        parse_str((string) parse_url($this->getSession()->getCurrentUrl(), PHP_URL_QUERY), $query);
        if (empty($query['id'])) {
            throw new ExpectationException('The current page is not a VPL activity page.', $this->getSession());
        }
        $this->getSession()->visit(
            $CFG->wwwroot . '/mod/vpl/forms/' . $paths[$page] . '?id=' . rawurlencode($query['id'])
        );
    }

    /**
     * Upload a fixture to a VPL filepicker, including pickers without labels.
     *
     * @When /^I upload the VPL fixture "([^"]*)" to the file field "([^"]*)"$/
     * @param string $filename Fixture filename.
     * @param string $field Filepicker field name.
     */
    public function i_upload_the_vpl_fixture_to_the_file_field(string $filename, string $field): void {
        $this->require_javascript();
        if (!$this->has_tag('_file_upload')) {
            throw new ExpectationException('VPL file uploads require the @_file_upload tag.', $this->getSession());
        }
        $path = __DIR__ . '/datafiles/' . $filename;
        if (!is_readable($path)) {
            throw new ExpectationException("The VPL fixture '$filename' cannot be read.", $this->getSession());
        }
        $picker = $this->find(
            'xpath',
            '//input[@name=' . behat_context_helper::escape($field) . ']' .
                '/ancestor::*[@data-fieldtype="filepicker"]'
        );
        $this->execute('behat_general::i_click_on_in_the', [
            'div.fp-btn-add a, input.fp-btn-choose',
            'css_element',
            $picker,
            'NodeElement',
        ]);
        $repositoryname = json_encode(get_string('pluginname', 'repository_upload'));
        $selected = $this->getSession()->evaluateScript("(function() {
            var names = document.querySelectorAll('.fp-repo-name');
            for (var i = 0; i < names.length; i++) {
                if (names[i].textContent.trim() === $repositoryname) {
                    names[i].closest('.fp-repo').click();
                    return true;
                }
            }
            return false;
        })()");
        if (!$selected) {
            throw new ExpectationException('The VPL upload repository is not available.', $this->getSession());
        }
        $ready = $this->getSession()->wait(
            self::get_extended_timeout() * 1000,
            "Array.prototype.some.call(document.querySelectorAll('input[name=\"repo_upload_file\"]'), function(input) {
                return input.getClientRects().length > 0;
            })"
        );
        if (!$ready) {
            throw new ExpectationException("The VPL upload form did not open for '$field'.", $this->getSession());
        }
        $file = null;
        foreach ($this->getSession()->getPage()->findAll('css', 'input[name="repo_upload_file"]') as $input) {
            if ($input->isVisible()) {
                $file = $input;
            }
        }
        if ($file === null) {
            throw new ExpectationException('The VPL upload input is not visible.', $this->getSession());
        }
        $file->attachFile($path);
        $uploadbutton = null;
        $uploadlabel = get_string('upload', 'repository');
        foreach ($this->getSession()->getPage()->findAll('css', 'button, input[type="submit"]') as $button) {
            $label = $button->getText() ?: $button->getAttribute('value');
            if ($label !== null && $button->isVisible() && trim($label) === $uploadlabel) {
                $uploadbutton = $button;
            }
        }
        if ($uploadbutton === null) {
            throw new ExpectationException('The VPL upload button is not visible.', $this->getSession());
        }
        $uploadbutton->press();
        $closed = $this->getSession()->wait(
            self::get_extended_timeout() * 1000,
            "Array.prototype.every.call(document.querySelectorAll('.file-picker'), function(picker) {
                return picker.getClientRects().length === 0;
            })"
        );
        if (!$closed) {
            throw new ExpectationException('The VPL upload dialog did not close.', $this->getSession());
        }
        $this->wait_for_pending_js();
    }

    /**
     * Check that the restricted editor cancels an external clipboard paste.
     *
     * @Then /^pasting "([^"]*)" into the VPL editor should be blocked$/
     * @param string $contents External clipboard contents.
     */
    public function pasting_into_the_vpl_editor_should_be_blocked(string $contents): void {
        $this->require_javascript();
        $this->find('css', '#vpl_tabs .ace_text-input');
        $this->wait_for_vpl_editor('true', 'The VPL editor did not finish loading before the paste.');
        $encodedcontents = json_encode($contents, JSON_THROW_ON_ERROR);
        $blocked = $this->getSession()->evaluateScript("(function() {
            var target = document.querySelector('#vpl_tabs .ace_text-input');
            var clipboard = new DataTransfer();
            clipboard.setData('text/plain', $encodedcontents);
            var event = new ClipboardEvent('paste', {
                bubbles: true,
                cancelable: true,
                clipboardData: clipboard
            });
            return !target.dispatchEvent(event) && event.defaultPrevented;
        })()");
        if (!$blocked) {
            throw new ExpectationException('The VPL editor did not block the external paste.', $this->getSession());
        }
    }

    /**
     * Wait for an editor condition and any VPL file transfer to finish.
     *
     * @param string $condition JavaScript expression to check.
     * @param string $message Failure diagnostic.
     * @throws ExpectationException If the editor does not become ready.
     */
    protected function wait_for_vpl_editor(string $condition, string $message): void {
        $session = $this->getSession();
        $ready = $session->wait(
            self::get_extended_timeout() * 1000,
            "document.querySelector('.vpl_ide_progressbar') === null && ($condition)"
        );
        if (!$ready) {
            throw new ExpectationException($message, $session);
        }
    }

    /**
     * Wait for the JavaScript suites and include their diagnostics in Behat failures.
     *
     * @Then /^the VPL JavaScript tests should pass$/
     * @throws ExpectationException If tests fail, do not start, or do not finish.
     */
    public function the_vpl_javascript_tests_should_pass(): void {
        $session = $this->getSession();
        $finished = $session->wait(
            self::get_extended_timeout() * 1000,
            "(function() {
                var report = document.getElementById('test_results');
                return report && /^(passed|failed)$/.test(report.getAttribute('data-status'));
            })()"
        );
        $report = $session->getPage()->find('css', '#test_results');
        if ($report === null) {
            throw new ExpectationException('The VPL JavaScript test report (#test_results) was not found.', $session);
        }
        $status = $report->getAttribute('data-status');
        $details = $report->getText();
        if (!$finished || !in_array($status, ['passed', 'failed'], true)) {
            throw new ExpectationException(
                "VPL JavaScript tests did not finish (status: $status).\n$details",
                $session
            );
        }
        if ($status !== 'passed') {
            throw new ExpectationException("VPL JavaScript tests failed.\n$details", $session);
        }
    }

    /**
     * Click on any element
     *
     * @Given /^I click on "([^"]*)" in VPL$/
     * @param string $selector
     * @return void
     */
    public function i_click_on_selector_in_vpl($selector) {
        $this->find('css', $selector);
        $encodedselector = json_encode($selector, JSON_THROW_ON_ERROR);
        $this->wait_for_vpl_editor(
            "(function() {
                var element = document.querySelector($encodedselector);
                return element && !element.disabled && !element.classList.contains('ui-state-disabled');
            })()",
            "The VPL element '$selector' did not become enabled."
        );
        $this->getSession()->evaluateScript("document.querySelector($encodedselector).click();");
        if ($selector === '#vpl_ide_save') {
            try {
                $this->wait_for_vpl_editor(
                    "document.querySelector('#vpl_ide_save').classList.contains('ui-state-disabled')",
                    'The VPL editor did not finish saving the files.'
                );
            } catch (ExpectationException $e) {
                $dialogs = $this->getSession()->evaluateScript("(function() {
                    return Array.prototype.filter.call(document.querySelectorAll('.ui-dialog'), function(dialog) {
                        return dialog.getClientRects().length > 0;
                    }).map(function(dialog) {
                        return dialog.innerText.trim();
                    }).join('\\n---\\n');
                })()");
                $message = 'The VPL editor did not finish saving the files.';
                if ($dialogs) {
                    $message .= "\nVisible VPL dialogs:\n" . $dialogs;
                }
                throw new ExpectationException($message, $this->getSession());
            }
        }
    }


    /**
     * Accept confirm popup
     *
     * @Given /^I accept confirm in VPL$/
     * @return void
     */
    public function i_accept_confirm_in_vpl() {
        $script = "window.confirm = function(){return true;};";
        $this->getSession()->evaluateScript($script);
    }
    /**
     * Generate JavaScript code to prepare file to drop
     *
     * @param string $filename File name
     * @param string $contents File contents, may be binary (zip, pdf, jpg, png)
     * @param string $target JavaScript to use as return value
     * @return string
     */
    protected function generate_drop_file($filename, $contents, $target) {
        $ext = pathinfo($filename, PATHINFO_EXTENSION);
        $binarytypes = ['application/zip' => 'zip',
                            'application/pdf' => 'pdf',
                            'image/png' => 'png',
                            'image/jpeg' => 'jpg',
                         ];
        $type = array_search($ext, $binarytypes);
        $script = "(function() {";
        if ($type === false) {
            $type = 'text/plain';
            $contentsesc = json_encode($contents, JSON_THROW_ON_ERROR);
            $script .= "var filedata = $contentsesc;";
        } else {
            $contentb64 = base64_encode($contents);
            $script .= "
                var StringOfBytes = atob('$contentb64');
                var bytes = new Array(StringOfBytes.length);
                for (var i = 0; i < StringOfBytes.length; i++) {
                    bytes[i] = StringOfBytes.charCodeAt(i);
                }
                var filedata = new Uint8Array(bytes);";
        }
        $filenameesc = json_encode($filename, JSON_THROW_ON_ERROR);
        $script .= "
                $target = new File([filedata], $filenameesc, {type: '$type', lastModified: Date.now()});
            })()";
        return $script;
    }

    /**
     * Track completion of a VPL file import and its delayed file list refresh.
     */
    protected function prepare_vpl_file_drop(): void {
        $this->getSession()->executeScript("(function() {
            var state = window.__vplBehatFileDrop = {
                ready: false,
                started: false,
                complete: false,
                blocked: false,
                restore: null
            };
            require(['mod_vpl/vplui'], function(module) {
                var VPLUI = module.VPLUI || module;
                var readSelectedFiles = VPLUI.readSelectedFiles;
                state.restore = function() {
                    VPLUI.readSelectedFiles = readSelectedFiles;
                    state.restore = null;
                };
                VPLUI.readSelectedFiles = function(files, save, end) {
                    state.started = true;
                    return readSelectedFiles.call(VPLUI, files, save, function() {
                        if (end) {
                            end();
                        }
                        state.restore();
                        window.VPLUtil.afterAll('vplBehatFileDrop', function() {
                            state.complete = true;
                        });
                    });
                };
                state.ready = true;
            });
        })()");
        $ready = $this->getSession()->wait(
            self::get_extended_timeout() * 1000,
            "window.__vplBehatFileDrop && window.__vplBehatFileDrop.ready"
        );
        if (!$ready) {
            throw new ExpectationException(
                'The VPL editor did not become ready to observe a file drop.',
                $this->getSession()
            );
        }
    }

    /**
     * Wait until the VPL has finished importing dropped files.
     *
     * @param string $description Description of the dropped files for the failure message.
     */
    protected function wait_for_vpl_file_drop(string $description): void {
        $session = $this->getSession();
        $complete = $session->wait(
            self::get_extended_timeout() * 1000,
            "(function() {
                var state = window.__vplBehatFileDrop;
                return state && (state.blocked || state.complete) &&
                    document.querySelector('.vpl_ide_progressbar') === null;
            })()"
        );
        if (!$complete) {
            throw new ExpectationException(
                "The VPL editor did not finish importing '$description'.",
                $session
            );
        }
    }

    /**
     * Drop a file that content text
     *
     * @Given /^I drop the file "([^"]*)" containing "((?:[^"]|\\.)*)" on "([^"]*)" in VPL$/
     *
     * @param string $filename Name of the file to drop
     * @param string $contents Contents of the file to drop, may be binary (zip, pdf, jpg, png)
     * @param string $selector CSS selector as drop target
     * @return void
     */
    public function i_drop_the_file_containing_on_in_vpl($filename, $contents, $selector) {
        $this->find('css', $selector);
        $this->wait_for_vpl_editor('true', 'The VPL editor did not finish loading before the file drop.');
        // Testing framework does not accept heredoc syntax.
        $contents = str_replace("\\n", "\n", $contents);
        $scriptfile = $this->generate_drop_file($filename, $contents, 'file');
        $encodedselector = json_encode($selector, JSON_THROW_ON_ERROR);
        $this->prepare_vpl_file_drop();
        $script = "(function() {
            var file;
            $scriptfile;
            var datat = new DataTransfer();
            datat.items.add(file);
            var dropEvent = new Event('drop',
                {
                    bubbles: true,
                    cancelable: true
                });
            dropEvent.dataTransfer = datat;
            var element = document.querySelector($encodedselector);
            if (!element.dispatchEvent(dropEvent)) {
                setTimeout(function() {
                    var state = window.__vplBehatFileDrop;
                    if (!state.started) {
                        state.blocked = true;
                        if (state.restore) {
                            state.restore();
                        }
                    }
                }, 100);
            }
        })()";
        $this->getSession()->evaluateScript($script);
        $this->wait_for_vpl_file_drop($filename);
    }

    /**
     * Drop files from datafile subdirectory
     *
     * @Given /^I drop the files? "([^"]*)" on "([^"]*)" in VPL$/
     *
     * @param string $filenames Files to drop separate by '|`' g.e. a.c|b.c
     * @param string $selector CSS selector as drop target
     * @return void
     */
    public function i_drop_the_file_on_in_vpl($filenames, $selector) {
        $this->find('css', $selector);
        $this->wait_for_vpl_editor('true', 'The VPL editor did not finish loading before the file drop.');
        $script = "(function() {
            var file;
            var filelist = [];";
        $files = preg_split("/[|]/", $filenames);
        foreach ($files as $filename) {
            if ($filename == '') {
                throw new ExpectationException(
                    'Bad format for file names "' . $filenames . '"',
                    $this->getSession()
                );
            }
            $contents = file_get_contents(__DIR__ . "/datafiles/" . $filename);
            if ($contents === false) {
                throw new ExpectationException(
                    'The file "' . $filename . '" cannot be read',
                    $this->getSession()
                );
            }
            $scriptfile = $this->generate_drop_file($filename, $contents, 'file');
            $script .= "$scriptfile; filelist.push(file);";
        }
        $script .= "
            var datat = new DataTransfer();
            for (var i = 0; i < filelist.length; i++) {
                datat.items.add(filelist[i]);
            }
        ";
        $encodedselector = json_encode($selector, JSON_THROW_ON_ERROR);
        $this->prepare_vpl_file_drop();
        $script .= "var dropEvent = new Event('drop',
                {
                    bubbles: true,
                    cancelable: true
                });
            dropEvent.dataTransfer = datat;
            var element = document.querySelector($encodedselector);
            if (!element.dispatchEvent(dropEvent)) {
                setTimeout(function() {
                    var state = window.__vplBehatFileDrop;
                    if (!state.started) {
                        state.blocked = true;
                        if (state.restore) {
                            state.restore();
                        }
                    }
                }, 100);
            }
        })()";
        $this->getSession()->evaluateScript($script);
        $this->wait_for_vpl_file_drop($filenames);
    }
}
