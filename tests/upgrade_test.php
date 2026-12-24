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
 * Theme upgrade step tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb;

/**
 * Tests for the steps in db/upgrade.php.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversFunction('xmldb_theme_gcweb_upgrade')]
final class upgrade_test extends \advanced_testcase {
    /**
     * Retiring "Hide local login" keeps the login form hidden on sites that had it on.
     *
     * @param string $hidelocallogin Saved value of the retired theme setting.
     * @param int $showloginform Saved value of Moodle's "Display manual login form" setting.
     * @param int $expected Expected value of "Display manual login form" after the upgrade.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('hidelocallogin_provider')]
    public function test_hidelocallogin_retired(string $hidelocallogin, int $showloginform, int $expected): void {
        global $CFG;
        require_once($CFG->libdir . '/upgradelib.php');
        require_once(__DIR__ . '/../db/upgrade.php');

        $this->resetAfterTest();
        set_config('version', 2026121901, 'theme_gcweb');
        set_config('hidelocallogin', $hidelocallogin, 'theme_gcweb');
        set_config('showloginform', $showloginform);

        xmldb_theme_gcweb_upgrade(2026121901);

        $this->assertEquals($expected, get_config('core', 'showloginform'));
        $this->assertFalse(get_config('theme_gcweb', 'hidelocallogin'));
    }

    /**
     * Renaming the default colour scheme value migrates 'applications' to 'gcweb' and leaves others untouched.
     */
    public function test_colourscheme_applications_migrated_to_gcweb(): void {
        global $CFG;
        require_once($CFG->libdir . '/upgradelib.php');
        require_once(__DIR__ . '/../db/upgrade.php');

        $this->resetAfterTest();
        set_config('version', 2026122000, 'theme_gcweb');
        set_config('colourscheme', 'applications', 'theme_gcweb');

        xmldb_theme_gcweb_upgrade(2026122000);

        $this->assertSame('gcweb', get_config('theme_gcweb', 'colourscheme'));

        set_config('version', 2026122000, 'theme_gcweb');
        set_config('colourscheme', 'gcds', 'theme_gcweb');
        xmldb_theme_gcweb_upgrade(2026122000);
        $this->assertSame('gcds', get_config('theme_gcweb', 'colourscheme'));
    }

    /**
     * Combinations of the retired theme setting and Moodle's setting.
     *
     * @return array
     */
    public static function hidelocallogin_provider(): array {
        return [
            'theme setting on' => ['1', 1, 0],
            'theme setting off' => ['0', 1, 1],
            'form already hidden by Moodle' => ['0', 0, 0],
        ];
    }
}
