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
 * Theme settings tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

/**
 * Tests for theme settings initialization and reset.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class settings_test extends \advanced_testcase {
    /**
     * Loading settings without an init flag must preserve saved values.
     */
    #[\PHPUnit\Framework\Attributes\CoversNothing]
    public function test_missing_init_flag_does_not_overwrite_saved_settings(): void {
        global $CFG;

        $this->resetAfterTest();
        $this->setAdminUser();

        set_config('showprofileemaildisplay', 0, 'theme_gcweb');
        set_config('confirmlogout', 1, 'theme_gcweb');
        set_config('alert1type', 'danger', 'theme_gcweb');
        set_config('scss', '.legacy { color: red; }', 'theme_gcweb');
        unset_config('showprofilecity', 'theme_gcweb');
        unset_config('init', 'theme_gcweb');

        require_once($CFG->libdir . '/adminlib.php');
        \admin_get_root(true, true);

        $this->assertEquals(0, get_config('theme_gcweb', 'showprofileemaildisplay'));
        $this->assertEquals(1, get_config('theme_gcweb', 'confirmlogout'));
        $this->assertSame('danger', get_config('theme_gcweb', 'alert1type'));
        $this->assertSame('.legacy { color: red; }', get_config('theme_gcweb', 'scss'));
        $this->assertSame('1', get_config('theme_gcweb', 'showprofilecity'));
        $this->assertSame('1', get_config('theme_gcweb', 'init'));
    }

    /**
     * Only a site administrator with a valid session key can reset settings.
     *
     * @param bool $admin Whether the current user is a site administrator.
     * @param bool $validkey Whether the request has a valid session key.
     * @param bool $reset Whether saved settings should be reset.
     */
    #[\PHPUnit\Framework\Attributes\CoversNothing]
    #[\PHPUnit\Framework\Attributes\DataProvider('reset_request_provider')]
    public function test_reset_request(bool $admin, bool $validkey, bool $reset): void {
        global $CFG;

        $this->resetAfterTest();
        if ($admin) {
            $this->setAdminUser();
        } else {
            $this->setUser($this->getDataGenerator()->create_user());
        }
        set_config('init', 1, 'theme_gcweb');
        set_config('showprofileemaildisplay', 0, 'theme_gcweb');
        set_config('scss', '.legacy { color: red; }', 'theme_gcweb');

        $originalget = $_GET;
        $originalpost = $_POST;
        try {
            $_POST = [];
            $_GET = ['resettheme' => 1, 'sesskey' => $validkey ? sesskey() : 'invalid'];
            require_once($CFG->libdir . '/adminlib.php');
            \admin_get_root(true, true);

            $this->assertSame($reset ? '1' : '0', get_config('theme_gcweb', 'showprofileemaildisplay'));
            $this->assertSame($reset ? '' : '.legacy { color: red; }', get_config('theme_gcweb', 'scss'));
            // The plugin stays installed.
            $this->assertNotEmpty(get_config('theme_gcweb', 'version'));
        } finally {
            $_GET = $originalget;
            $_POST = $originalpost;
        }
    }

    /**
     * Reset request permissions and session-key combinations.
     *
     * @return array
     */
    public static function reset_request_provider(): array {
        return [
            'non-admin with valid key' => [false, true, false],
            'admin with invalid key' => [true, false, false],
            'admin with valid key' => [true, true, true],
        ];
    }
}
