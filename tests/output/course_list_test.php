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
 * Course list display settings tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\output;

/**
 * Tests for the course list display settings.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(course_list::class)]
final class course_list_test extends \advanced_testcase {
    /**
     * The aspect ratio setting becomes a CSS ratio, and an invalid value can't add CSS to the page.
     */
    public function test_css_variables(): void {
        $css = course_list::css_variables((object) ['cardaspect' => '66.6%']);
        $this->assertStringContainsString('--gcweb-card-ratio:100 / 66.6;', $css);

        $css = course_list::css_variables((object) ['cardaspect' => '50%;}body{display:none']);
        $this->assertStringContainsString('--gcweb-card-ratio:100 / 66.6;', $css);
        $this->assertStringNotContainsString('display:none', $css);
    }
}
