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
// along with VPL.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Tests for VPL language files.
 *
 * @package mod_vpl
 * @copyright 2026 Juan Carlos Rodríguez-del-Pino
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace mod_vpl;

/**
 * Tests for VPL language string ordering.
 *
 * @group mod_vpl
 * @group mod_vpl_lang_strings
 * @coversNothing
 */
final class lang_strings_test extends \advanced_testcase {
    /**
     * Language string keys must be unique and alphabetically ordered.
     */
    public function test_language_string_keys_are_ordered(): void {
        $files = glob(dirname(__DIR__) . '/lang/*/*.php');
        $this->assertNotFalse($files);
        $this->assertNotEmpty($files, 'No VPL language files were found.');

        foreach ($files as $file) {
            $lines = file($file, FILE_IGNORE_NEW_LINES);
            $this->assertNotFalse($lines, "Unable to read language file '{$file}'.");

            $keys = [];
            $keylines = [];
            foreach ($lines as $index => $line) {
                if (preg_match('/^\s*\$string\[\'([^\']+)\'\]\s*=/', $line, $matches) !== 1) {
                    continue;
                }

                $key = $matches[1];
                $linenumber = $index + 1;
                if (isset($keylines[$key])) {
                    $this->fail(
                        "Duplicate string key '{$key}' in '{$file}' on lines {$keylines[$key]} and {$linenumber}."
                    );
                }
                $keys[] = $key;
                $keylines[$key] = $linenumber;
            }

            $this->assertNotEmpty($keys, "No string keys were found in '{$file}'.");
            for ($index = 1; $index < count($keys); $index++) {
                $previous = $keys[$index - 1];
                $current = $keys[$index];
                if (strcmp($previous, $current) > 0) {
                    $this->fail(
                        "String key '{$current}' on line {$keylines[$current]} is out of order in '{$file}'; " .
                        "it must come before '{$previous}' on line {$keylines[$previous]}."
                    );
                }
            }
        }
    }
}
