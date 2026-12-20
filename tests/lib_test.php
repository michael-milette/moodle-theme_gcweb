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
 * Theme library callback tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

/**
 * Tests for the theme callbacks in lib.php.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_gcweb_page_init')]
#[\PHPUnit\Framework\Attributes\CoversFunction('theme_gcweb_get_extra_scss')]
final class lib_test extends \advanced_testcase {
    /**
     * Pages using this theme keep the leading zero on day numbers in dates.
     */
    public function test_page_init_keeps_leading_zero_on_days(): void {
        global $CFG;

        $this->resetAfterTest();
        unset($CFG->nofixday);

        \core\output\theme_config::load('gcweb')->init_page(new \moodle_page());

        $this->assertTrue($CFG->nofixday);
        $this->assertSame('2022-10-05', userdate(make_timestamp(2022, 10, 5, 12), '%Y-%m-%d', 'UTC'));
    }

    /**
     * A nofixday value set in Moodle's config.php is not overridden.
     */
    public function test_page_init_respects_nofixday_from_config(): void {
        global $CFG;

        $this->resetAfterTest();
        $CFG->nofixday = false;

        \core\output\theme_config::load('gcweb')->init_page(new \moodle_page());

        $this->assertFalse($CFG->nofixday);
    }

    /**
     * Turning off a profile section setting hides that section of the Edit profile form.
     */
    public function test_extra_scss_hides_profile_sections(): void {
        global $CFG;
        require_once($CFG->dirroot . '/theme/gcweb/lib.php');

        $this->resetAfterTest();
        set_config('showprofileinterests', 0, 'theme_gcweb');
        set_config('showprofilepictureofuser', 1, 'theme_gcweb');

        $scss = theme_gcweb_get_extra_scss(\core\output\theme_config::load('gcweb'));

        $this->assertMatchesRegularExpression('/(^|[\s,])#id_moodle_interests[\s,{]/', $scss);
        $this->assertStringNotContainsString('id_moodle_picture', $scss);
    }
}
