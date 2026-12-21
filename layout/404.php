<?php
// This file is part of the WET-BOEW-Moodle theme for Moodle - https://moodle.org/
//
// WET-BOEW-Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Contact Form is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Contact Form.  If not, see <https://www.gnu.org/licenses/>.

/**
 * The "Page not found" page for sites whose web server still points 404 errors here.
 *
 * Kept for sites that copied the theme's old webroot.htaccess. New sites should point 404 errors at Moodle's
 * /error/index.php, which shows the same page (see README.md).
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. - www.tngconsulting.ca
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// 404 error pages must be accessible to visitors who are not signed in.
// phpcs:disable moodle.Files.RequireLogin.Missing
require_once(__DIR__ . '/../../../config.php');

http_response_code(404);
\theme_gcweb\output\page_not_found::setup_page();

echo $OUTPUT->header();
echo $OUTPUT->render(new \theme_gcweb\output\page_not_found());
echo $OUTPUT->footer();
