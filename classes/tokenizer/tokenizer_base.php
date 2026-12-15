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
 * VPLT:: Basic utilities for tokenizer
 *
 * @package mod_vpl
 * @copyright 2022 David Parreño Barbuzano
 * @license http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @author David Parreño Barbuzano <losedavidpb@gmail.com>
 */
namespace mod_vpl\tokenizer;

// @codeCoverageIgnoreStart
if (!function_exists(__NAMESPACE__ . '\str_starts_with')) {
    /**
     * Check if a string starts with a given substring.
     *
     * @param string $haystack The string to search in.
     * @param string $needle The substring to search for at the start of $haystack.
     * @return bool True if $haystack starts with $needle, false otherwise.
     */
    function str_starts_with($haystack, $needle) {
        return (string)$needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}

if (!function_exists(__NAMESPACE__ . '\str_ends_with')) {
    /**
     * Check if a string ends with a given substring.
     *
     * @param string $haystack The string to search in.
     * @param string $needle The substring to search for at the end of $haystack.
     * @return bool True if $haystack ends with $needle, false otherwise.
     */
    function str_ends_with($haystack, $needle) {
        return $needle !== '' && substr($haystack, -strlen($needle)) === (string)$needle;
    }
}
// @codeCoverageIgnoreEnd

/**
 * This class was not designed to be used as a real tokenizer,
 * but it has many useful tools used by tokenizers.
 */
class tokenizer_base {
    /**
     * @var array $states List of states for current tokenizer
     * This is used to store the rules for each state.
     */
    protected $states;

    /**
     * @var array $matchmappings List of matching maps for each state
     * This is used to map the tokens to the states.
     */
    protected $matchmappings;

    /**
     * @var array $regexprs List of regular expressions for each state
     * This is used to match the tokens in the source code.
     */
    protected $regexprs;

    /**
     * @var array $tokens List of tokens for current tokenizer
     */
    protected $tokens;

    /**
     * Constructor for tokenizer_base
     * @codeCoverageIgnore
     */
    public function __construct() {
        $this->tokens = [];
        $this->states = [];
        $this->matchmappings = [];
        $this->regexprs = [];
    }

    /**
     * Get tokens for current tokenizer
     *
     * @return array
     * @codeCoverageIgnore
     */
    public function get_tokens(): array {
        return $this->tokens;
    }

    /**
     * Get states for current tokenizer
     *
     * @return array
     * @codeCoverageIgnore
     */
    protected function get_states(): array {
        return $this->states;
    }

    /**
     * Get matching map for current tokenizer
     *
     * @return array
     * @codeCoverageIgnore
     */
    protected function get_matchmappings(): array {
        return $this->matchmappings;
    }

    /**
     * Get regex of each state for current tokenizer
     *
     * @return array
     * @codeCoverageIgnore
     */
    protected function get_regexprs(): array {
        return $this->regexprs;
    }

    /**
     * Check if passed value has an available data type
     *
     * @param mix $value value to check
     * @param string $typename data type which must have $value
     * @return bool|int
     */
    protected static function check_type($value, string $typename) {
        $condtypes = [
            "number" => function ($val) {
                return is_numeric($val);
            },
            "string" => function ($val) {
                return is_string($val);
            },
            "object" => function ($val) {
                return is_object($val);
            },
            "bool"   => function ($val) {
                return is_bool($val);
            },
            "array"  => function ($val) {
                return is_array($val);
            },
        ];

        if (str_starts_with($typename, "array_") && is_array($value)) {
            $typearray = substr($typename, 6);

            foreach ($value as $indexval => $val) {
                if (isset($condtypes[$typearray])) {
                    if ($condtypes[$typearray]($val) !== true) {
                        return $indexval;
                    }
                } else {
                    return $indexval;
                }
            }

            return true;
        } else if (!str_starts_with($typename, "array_")) {
            if (isset($condtypes[$typename])) {
                return $condtypes[$typename]($value);
            }
        }

        return false;
    }

    /**
     * Check if passed state contains passed rule
     *
     * @param array $state state that could have $rule
     * @param object $rule rule to search
     * @return bool
     */
    protected static function contains_rule(array $state, object $rule): bool {
        $found = false;

        $tokensrule = get_object_vars($rule);
        foreach ($state as $ruleorig) {
            $tokensorig = get_object_vars($ruleorig);
            if (count($tokensorig) == count($tokensrule)) {
                $found = true;
                foreach ($tokensorig as $name => $value) {
                    if (array_key_exists($name, $tokensrule)) {
                        if ($tokensrule[$name] != $value) {
                            $found = false;
                            break;
                        }
                    } else {
                        $found = false;
                        break;
                    }
                }
                if ($found == true) {
                    break;
                }
            }
        }

        return $found;
    }

    /**
     * Check data type of token
     *
     * @param string|array $token value for a token
     * @param array $availabletokens list of available tokens
     * @return bool
     */
    protected static function check_token($token, array $availabletokens): bool {
        $tokens = is_string($token) ? [$token] : $token;

        if (is_array($tokens) && count($tokens) == 0) {
            return false;
        }

        foreach ($tokens as $value) {
            if (!array_key_exists($value, $availabletokens)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Remove Capturing Groups based on Ace Editor tokenizer.js
     * (https://github.com/ajaxorg/ace/blob/master/lib/ace/tokenizer.js).
     *
     * @param string $src source string with capturing groups
     * @return string
     */
    protected static function remove_capturing_groups(string $src): string {
        $regex = preg_replace_callback("/\\.|\[(?:\\.|[^\\\]])*|\(\?[:=!<imsxUJ-]|(\()/", function ($value) {
            return strcmp($value[0], "(") == 0 ? "(?:" : $value[0];
        }, $src);

        return preg_replace("/\(\?:\)/", "()", $regex);
    }

    /**
     * Get an array of tokens extracted from capturing groups
     *
     * @param int    $numline number of line each token
     * @param array  $type list of types for each token
     * @param string $value expression with values for each group
     * @param string $regex regular expression with capturing groups
     * @return array
     */
    protected static function get_token_array(int $numline, array $type, string $value, string $regex): array {
        $tokenarray = [];

        if (preg_match_all("/\(\?:/", $regex, $matches, PREG_OFFSET_CAPTURE) >= 1) {
            if (count($type) === count($matches[0])) {
                $offset = $matches[0][0][1];
                $restvalue = $value;

                for ($i = 0; $i < count($matches[0]); $i++) {
                    if ($i != count($matches[0]) - 1) {
                        $length = $matches[0][$i + 1][1] - $offset;
                        $sub = substr($regex, $offset, $length);
                        $umod = (strpos($sub, '\x{') !== false) ? 'u' : '';
                        $regexi = "\x01" . $sub . "\x01" . $umod;
                        $offset = $matches[0][$i + 1][1];

                        preg_match($regexi, $restvalue, $matchesvalue);
                        $tokenarray[] = new token($type[$i], $matchesvalue[0], $numline);
                        $restvalue = substr($restvalue, strlen($matchesvalue[0]));
                    } else {
                        $length = strlen($value) - $offset;
                        $sub = substr($regex, $offset, $length);
                        $umod = (strpos($sub, '\x{') !== false) ? 'u' : '';
                        $regexi = "\x01" . $sub . "\x01" . $umod;
                        $tokenarray[] = new token($type[$i], $restvalue, $numline);
                    }
                }
            }
        }

        return $tokenarray;
    }
}
