<?php
// This file is part of Moodle - https://moodle.org/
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
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Hook callbacks for the GCWeb theme.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$callbacks = [
    [
        'hook' => \core\hook\di_configuration::class,
        'callback' => [\theme_gcweb\hook_callbacks::class, 'provide_di_configuration'],
    ],
    [
        'hook' => \core\hook\output\before_html_attributes::class,
        'callback' => [\theme_gcweb\hook_callbacks::class, 'before_html_attributes'],
        // Run after theme_boost's listener (priority 100), which adds the colour mode attributes.
        'priority' => 0,
    ],
];
