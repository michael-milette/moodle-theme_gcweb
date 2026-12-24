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
 * Colour scheme tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

use core\output\theme_config;
use theme_gcweb\admin\setting_colour;
use theme_gcweb\local\colour_scheme;

/**
 * Tests for the colour schemes and the custom colour setting.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(colour_scheme::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(setting_colour::class)]
final class colour_scheme_test extends \advanced_testcase {
    /** @var string[][] Text role => background roles it is shown on. */
    const TEXT_PAIRS = [
        'appbar-color' => ['appbar-bg'],
        'appbar-account-color' => ['appbar-account-bg'],
        'appbar-account-active-color' => ['appbar-btn-active-bg'],
        'menu-color' => ['menu-bg', 'menu-hover-bg'],
        'submenu-color' => ['submenu-bg', 'submenu-more-bg', 'menu-hover-bg'],
        'courseindex-color' => ['courseindex-bg', 'courseindex-hover-bg'],
        'courseindex-current-color' => ['courseindex-current-bg'],
    ];

    /**
     * Contrast ratios match the WCAG 2.2 formula.
     */
    public function test_contrast_ratio(): void {
        $this->assertEqualsWithDelta(21, colour_scheme::contrast_ratio('#000000', '#ffffff'), 0.001);
        $this->assertEqualsWithDelta(1, colour_scheme::contrast_ratio('#26374a', '#26374a'), 0.001);
        // The lightest grey that passes on white.
        $this->assertEqualsWithDelta(4.54, colour_scheme::contrast_ratio('#767676', '#ffffff'), 0.01);
    }

    /**
     * Colours are accepted as #rgb or #rrggbb only.
     */
    public function test_normalise(): void {
        $this->assertSame('#aabbcc', colour_scheme::normalise('#ABC'));
        $this->assertSame('#26374a', colour_scheme::normalise(' 26374A '));
        $this->assertNull(colour_scheme::normalise('red'));
        $this->assertNull(colour_scheme::normalise('rgb(0, 0, 0)'));
        $this->assertNull(colour_scheme::normalise('#12345'));
    }

    /**
     * Every text colour has at least 4.5:1 contrast with its backgrounds, in the GC Design System scheme and
     * for custom colours that are light, dark or in the middle, where neither white nor black text is easy.
     *
     * @param string $scheme The colour scheme.
     * @param string[] $custom Custom colours.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('scheme_provider')]
    public function test_text_contrast(string $scheme, array $custom): void {
        $settings = (object) (['colourscheme' => $scheme] + $custom);
        $colours = colour_scheme::get_colours($settings);
        foreach (self::TEXT_PAIRS as $text => $backgrounds) {
            foreach ($backgrounds as $background) {
                $ratio = colour_scheme::contrast_ratio($colours[$text], $colours[$background]);
                $this->assertGreaterThanOrEqual(colour_scheme::MIN_TEXT_CONTRAST, $ratio, "$text on $background");
            }
        }
        $whitetext = [
            'primary', 'link-color', 'link-hover-color', 'btn-primary-hover-bg',
            'mobilemenu-header-bg', 'mobilemenu-bg', 'mobilemenu-info-bg', 'search-btn-bg', 'search-btn-hover-bg',
        ];
        foreach ($whitetext as $role) {
            $ratio = colour_scheme::contrast_ratio($colours[$role], '#ffffff');
            $this->assertGreaterThanOrEqual(colour_scheme::MIN_TEXT_CONTRAST, $ratio, "$role and white");
        }
    }

    /**
     * Colour schemes to check.
     *
     * @return array[]
     */
    public static function scheme_provider(): array {
        $custom = fn($appbar, $menu, $courseindex, $accent) => [colour_scheme::CUSTOM, [
            'colourappbar' => $appbar,
            'colourmenu' => $menu,
            'colourcourseindex' => $courseindex,
            'colouraccent' => $accent,
        ]];
        return [
            'GC Design System' => [colour_scheme::GCDS, []],
            'Custom defaults' => $custom('#38414d', '#e1e4e7', '#26374a', '#2572b4'),
            'Custom white' => $custom('#ffffff', '#ffffff', '#ffffff', '#000000'),
            'Custom black' => $custom('#000000', '#000000', '#000000', '#333333'),
            'Custom middle' => $custom('#777777', '#808080', '#7a7a7a', '#2572b4'),
            'Custom bright' => $custom('#00a0ff', '#ff8800', '#33cc33', '#a62a1e'),
        ];
    }

    /**
     * A course index that is almost as light as the page gets a visible line along its edge. Others don't.
     */
    public function test_courseindex_border(): void {
        $colours = colour_scheme::get_colours((object) ['colourscheme' => colour_scheme::GCDS]);
        $this->assertSame('#d9d9d9', $colours['courseindex-border']);

        $light = colour_scheme::get_custom_colours('#38414d', '#e1e4e7', '#f8f8f8', '#2572b4');
        $this->assertNotSame('transparent', $light['courseindex-border']);
        $this->assertGreaterThan(1.2, colour_scheme::contrast_ratio($light['courseindex-border'], '#ffffff'));

        $dark = colour_scheme::get_custom_colours('#38414d', '#e1e4e7', '#26374a', '#2572b4');
        $this->assertSame('transparent', $dark['courseindex-border']);
    }

    /**
     * GCWeb for Applications adds nothing, and custom colours that can't be used fall back to the defaults.
     */
    public function test_get_scss(): void {
        $this->assertSame('', colour_scheme::get_scss((object) []));
        $this->assertSame('', colour_scheme::get_scss((object) ['colourscheme' => colour_scheme::GCWEB]));

        $scss = colour_scheme::get_scss((object) [
            'colourscheme' => colour_scheme::CUSTOM,
            'colourappbar' => 'not a colour',
            'colourmenu' => '#fff',
            'colourcourseindex' => '#26374a',
            'colouraccent' => '#ffff00',
        ]);
        $this->assertStringContainsString("\$gcweb-appbar-bg: #38414d !default;\n", $scss);
        $this->assertStringContainsString("\$gcweb-menu-bg: #ffffff !default;\n", $scss);
        $this->assertStringContainsString("\$gcweb-primary: #2572b4 !default;\n", $scss);
    }

    /**
     * Each colour scheme compiles, runtime subtheme overrides are emitted, and "Raw initial SCSS" still overrides.
     */
    public function test_schemes_compile(): void {
        $this->resetAfterTest();

        set_config('colourscheme', colour_scheme::GCDS, 'theme_gcweb');
        $css = theme_config::load('gcweb')->get_css_content_debug('scss', null, null);
        $this->assertStringContainsString('--gcweb-appbar-bg: #ffffff', $css);
        $this->assertStringContainsString('--gcweb-primary: #26374a', $css);
        // A thick line above the main menu and no lines between its items.
        $this->assertStringContainsString('border-top: 3px solid var(--gcweb-menu-top-border)', $css);
        $this->assertStringContainsString('--gcweb-menu-divider: transparent', $css);
        // Dropdown menus are cards under [data-gcweb-subtheme="gcds"].
        $this->assertStringContainsString('[data-gcweb-subtheme="gcds"] #wb-sm .menu .sm.open::before', $css);
        // Runtime subtheme overrides are included for ?subtheme= switching.
        $this->assertStringContainsString('[data-gcweb-subtheme-override="gcweb"]:not([data-bs-theme="dark"])', $css);
        $this->assertStringContainsString('[data-gcweb-subtheme-override="gcds"]:not([data-bs-theme="dark"])', $css);
        $this->assertStringContainsString('[data-gcweb-subtheme-override="custom"]:not([data-bs-theme="dark"])', $css);

        set_config('colourscheme', colour_scheme::CUSTOM, 'theme_gcweb');
        set_config('colourappbar', '#004c3f', 'theme_gcweb');
        set_config('scsspre', '$gcweb-primary: #123456;', 'theme_gcweb');
        $css = theme_config::load('gcweb')->get_css_content_debug('scss', null, null);
        $this->assertStringContainsString('--gcweb-appbar-bg: #004c3f', $css);
        $this->assertStringContainsString('--gcweb-primary: #123456', $css);
    }

    /**
     * The colour setting saves colours as #rrggbb and refuses ones it can't use.
     */
    public function test_setting_colour(): void {
        global $CFG;
        require_once($CFG->libdir . '/adminlib.php');
        $this->resetAfterTest();
        $setting = new setting_colour('theme_gcweb/colouraccent', 'Accent', '', '#2572b4', 4.5);

        $this->assertSame('', $setting->write_setting('#26C'));
        $this->assertSame('#2266cc', get_config('theme_gcweb', 'colouraccent'));

        $this->assertSame(get_string('colourinvalid', 'theme_gcweb'), $setting->write_setting('red'));
        $this->assertStringContainsString('4.5:1', $setting->write_setting('#ffff00'));
        $this->assertSame('#2266cc', get_config('theme_gcweb', 'colouraccent'));

        $this->assertSame('', $setting->write_setting(''));
        $this->assertSame('#2572b4', get_config('theme_gcweb', 'colouraccent'));
    }
}
