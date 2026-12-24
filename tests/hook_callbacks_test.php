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
#[\PHPUnit\Framework\Attributes\CoversClass(\theme_gcweb\local\url_mode::class)]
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
        unset($_COOKIE[\theme_gcweb\local\url_mode::COOKIE_SUBTHEME]);
        unset($_COOKIE[\theme_gcweb\local\url_mode::COOKIE_COLOUR]);
    }

    /**
     * Clean up superglobals after each test.
     */
    protected function tearDown(): void {
        unset($_GET['subtheme'], $_GET['colour']);
        unset($_COOKIE[\theme_gcweb\local\url_mode::COOKIE_SUBTHEME]);
        unset($_COOKIE[\theme_gcweb\local\url_mode::COOKIE_COLOUR]);
        parent::tearDown();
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
        $this->assertStringContainsString('data-gcweb-subtheme="gcweb"', $attributes);
    }

    /**
     * URL parameters subtheme and colour are ignored when allowthemechangeonurl is disabled.
     */
    public function test_url_mode_ignored_when_disabled(): void {
        set_config('allowthemechangeonurl', 0);
        set_config('colourscheme', 'gcweb', 'theme_gcweb');
        $_GET['subtheme'] = 'gcds';
        $_GET['colour'] = 'light';

        \theme_gcweb\local\url_mode::process_request();

        $this->assertArrayNotHasKey(\theme_gcweb\local\url_mode::COOKIE_SUBTHEME, $_COOKIE);
        $this->assertArrayNotHasKey(\theme_gcweb\local\url_mode::COOKIE_COLOUR, $_COOKIE);
        $attributes = $this->get_html_attributes('gcweb');
        $this->assertStringContainsString('data-gcweb-subtheme="gcweb"', $attributes);
        $this->assertStringNotContainsString('data-gcweb-subtheme-override', $attributes);
        $this->assertStringContainsString('data-bs-theme="dark"', $attributes);
    }

    /**
     * URL parameter subtheme switches the subtheme via cookie without changing the DB setting.
     *
     * @param string $param Value passed in ?subtheme=.
     * @param string $expected Resolved subtheme value.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('subtheme_provider')]
    public function test_url_subtheme_override(string $param, string $expected): void {
        set_config('allowthemechangeonurl', 1);
        set_config('colourscheme', 'gcds', 'theme_gcweb');
        $_GET['subtheme'] = $param;

        \theme_gcweb\local\url_mode::process_request();

        $this->assertSame($expected, $_COOKIE[\theme_gcweb\local\url_mode::COOKIE_SUBTHEME]);
        // Database setting must not be modified.
        $this->assertSame('gcds', get_config('theme_gcweb', 'colourscheme'));

        $attributes = $this->get_html_attributes('gcweb');
        $this->assertStringContainsString('data-gcweb-subtheme="' . $expected . '"', $attributes);
        $this->assertStringContainsString('data-gcweb-subtheme-override="' . $expected . '"', $attributes);
    }

    /**
     * Subtheme URL parameter cases.
     *
     * @return array
     */
    public static function subtheme_provider(): array {
        return [
            'gcweb' => ['gcweb', 'gcweb'],
            'gcds' => ['gcds', 'gcds'],
            'custom' => ['custom', 'custom'],
            'invalid falls back to gcweb' => ['bogus', 'gcweb'],
            'empty falls back to gcweb' => ['', 'gcweb'],
        ];
    }

    /**
     * URL parameter colour switches colour mode via cookie without changing DB settings.
     *
     * @param string $param Value passed in ?colour=.
     * @param string|null $expectedcookie Saved cookie value, or null when deleted.
     * @param string|null $expectedbstheme Expected data-bs-theme attribute, or null when omitted.
     * @param string|null $expectedcolourmode Expected data-colourmode attribute, or null when omitted.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('colour_provider')]
    public function test_url_colour_override(
        string $param,
        ?string $expectedcookie,
        ?string $expectedbstheme,
        ?string $expectedcolourmode,
    ): void {
        set_config('allowthemechangeonurl', 1);
        set_config('enablecolourmodes', 0, 'theme_boost');
        // Pre-seed a cookie so ?colour=off and invalid values prove they delete it.
        $_COOKIE[\theme_gcweb\local\url_mode::COOKIE_COLOUR] = 'dark';
        $_GET['colour'] = $param;

        \theme_gcweb\local\url_mode::process_request();

        // Database setting must not be modified.
        $this->assertEquals(0, get_config('theme_boost', 'enablecolourmodes'));

        $attributes = $this->get_html_attributes('gcweb');
        if ($expectedcookie === null) {
            $this->assertArrayNotHasKey(\theme_gcweb\local\url_mode::COOKIE_COLOUR, $_COOKIE);
            $this->assertStringNotContainsString('data-bs-theme', $attributes);
            $this->assertStringNotContainsString('data-colourmode', $attributes);
        } else {
            $this->assertSame($expectedcookie, $_COOKIE[\theme_gcweb\local\url_mode::COOKIE_COLOUR]);
            $this->assertStringContainsString('data-bs-theme="' . $expectedbstheme . '"', $attributes);
            $this->assertStringContainsString('data-colourmode="' . $expectedcolourmode . '"', $attributes);
        }
    }

    /**
     * Colour URL parameter cases.
     *
     * @return array
     */
    public static function colour_provider(): array {
        return [
            'light' => ['light', 'light', 'light', 'light'],
            'dark' => ['dark', 'dark', 'dark', 'dark'],
            'auto' => ['auto', 'auto', 'light', 'auto'],
            'off deletes cookie' => ['off', null, null, null],
            'invalid deletes cookie' => ['neon', null, null, null],
        ];
    }

    /**
     * Clearing the colour override with ?colour=off falls back to the database setting and user preference.
     */
    public function test_url_colour_off_reverts_to_database_setting(): void {
        set_config('allowthemechangeonurl', 1);
        set_config('enablecolourmodes', 1, 'theme_boost');
        $_COOKIE[\theme_gcweb\local\url_mode::COOKIE_COLOUR] = 'light';
        $_GET['colour'] = 'off';

        \theme_gcweb\local\url_mode::process_request();

        $this->assertArrayNotHasKey(\theme_gcweb\local\url_mode::COOKIE_COLOUR, $_COOKIE);
        // Reverts to the admin user's saved dark preference from setUp().
        $attributes = $this->get_html_attributes('gcweb');
        $this->assertStringContainsString('data-bs-theme="dark"', $attributes);
        $this->assertStringContainsString('data-colourmode="dark"', $attributes);
    }
}
