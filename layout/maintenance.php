<?php
// This file is part of the GCWeb theme for Moodle - https://moodle.org/
//
// GCWeb for Moodle LMS is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// GCWeb for Moodle LMS is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Maintenance layout: the "site under maintenance" message and upgrade and install pages.
 *
 * This must not have any blocks, links or API calls that could lead to database or cache use.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. - www.tngconsulting.ca
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$templatecontext = (new \theme_gcweb\output\maintenance($PAGE->pagetype))->export_for_template($OUTPUT);
$templatecontext['output'] = $OUTPUT;

echo $OUTPUT->render_from_template('theme_gcweb/maintenance', $templatecontext);
