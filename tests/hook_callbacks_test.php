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
 * Hook callback tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

/**
 * Tests for the GCWeb hook callbacks.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(hook_callbacks::class)]
final class hook_callbacks_test extends \advanced_testcase {
    /**
     * Turn on Boost's colour modes and choose dark mode for the admin user.
     */
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enablecolourmodes', 1, 'theme_boost');
        set_user_preference(\theme_boost\colour_mode::PREFERENCE, \theme_boost\colour_mode::DARK);
    }

    /**
     * Get the html tag attributes for a page that uses a theme.
     *
     * @param string $themename
     * @return string
     */
    private function get_html_attributes(string $themename): string {
        global $PAGE;

        $PAGE = new \moodle_page();
        $PAGE->set_url('/');
        $PAGE->set_context(\context_system::instance());
        $PAGE->force_theme($themename);
        return $PAGE->get_renderer('core')->htmlattributes();
    }

    /**
     * GCWeb pages keep the colour mode the user chose when Boost's colour modes are enabled.
     */
    public function test_gcweb_pages_keep_colour_mode(): void {
        $attributes = $this->get_html_attributes('gcweb');

        $this->assertStringContainsString('data-bs-theme="dark"', $attributes);
        $this->assertStringContainsString('data-colourmode="dark"', $attributes);
    }

    /**
     * Other themes keep the colour mode the user chose.
     */
    public function test_other_themes_keep_colour_mode(): void {
        $attributes = $this->get_html_attributes('boost');

        $this->assertStringContainsString('data-bs-theme="dark"', $attributes);
    }

    /**
     * Nothing is added when colour modes are turned off.
     */
    public function test_no_colour_mode_attributes_when_turned_off(): void {
        set_config('enablecolourmodes', 0, 'theme_boost');

        $attributes = $this->get_html_attributes('gcweb');

        $this->assertStringNotContainsString('data-bs-theme', $attributes);
    }
}
