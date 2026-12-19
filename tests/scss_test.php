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
 * Theme SCSS tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

use core\output\theme_config;
use theme_gcweb\local\raw_scss;

/**
 * Tests for compiling the theme SCSS with the raw SCSS settings.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(raw_scss::class)]
final class scss_test extends \advanced_testcase {
    /**
     * Raw initial SCSS can change the theme colours, and raw SCSS is added once, after the theme styles.
     */
    public function test_settings_are_compiled_with_theme_styles(): void {
        $this->resetAfterTest();
        set_config('scsspre', '$gcweb-link-color: #123456;', 'theme_gcweb');
        set_config('scss', '.gcweb-raw-scss-test { color: red; }', 'theme_gcweb');

        $css = theme_config::load('gcweb')->get_css_content_debug('scss', null, null);

        $this->assertStringContainsString('--gcweb-link-color: #123456', $css);
        $this->assertSame(1, substr_count($css, '.gcweb-raw-scss-test'));
        $this->assertGreaterThan(strpos($css, '--gcweb-link-color'), strpos($css, '.gcweb-raw-scss-test'));
    }

    /**
     * Only the setting that stops the theme from compiling is turned off, and it is kept as comments.
     */
    public function test_disable_broken_turns_off_only_the_broken_setting(): void {
        $this->resetAfterTest();
        $pre = '$gcweb-link-color: #123456;';
        $broken = ".old {\n    color: \$no-such-variable;\n}";
        set_config('scsspre', $pre, 'theme_gcweb');
        set_config('scss', $broken, 'theme_gcweb');

        $this->assertSame(['scss'], raw_scss::disable_broken());

        $this->assertSame($pre, get_config('theme_gcweb', 'scsspre'));
        $this->assertSame(raw_scss::comment_out($broken), get_config('theme_gcweb', 'scss'));
        $this->assertStringContainsString("//     color: \$no-such-variable;", get_config('theme_gcweb', 'scss'));

        // The theme now compiles, so running it again changes nothing.
        $this->assertSame([], raw_scss::disable_broken());
    }
}
