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
 * GCWeb theme upgrade steps.
 *
 * Sites upgrade in one step from the Moodle 3.x release of the theme (2022040100).
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/**
 * Upgrade the GCWeb theme.
 *
 * @param int $oldversion The version the site is upgrading from.
 * @return bool
 */
function xmldb_theme_gcweb_upgrade($oldversion) {
    if ($oldversion < 2026121400) {
        // Remove saved values of settings that no longer exist.
        // Columns: course cards now size themselves to the space available.
        unset_config('courselistcolumns', 'theme_gcweb');
        // MoodleNet profile: the profile field setting was removed for Moodle 5.
        unset_config('showprofilemoodlenetprofile', 'theme_gcweb');

        upgrade_plugin_savepoint(true, 2026121400, 'theme', 'gcweb');
    }

    if ($oldversion < 2026121501) {
        // Wrap Recently accessed courses: the Moodle 5 block shows pages of cards instead of a scrolling row.
        unset_config('wraprecentlyaccessedcourses', 'theme_gcweb');

        upgrade_plugin_savepoint(true, 2026121501, 'theme', 'gcweb');
    }

    if ($oldversion < 2026121502) {
        // Course page items: Moodle 5 shows the main menu and the course navigation the same on every page.
        foreach (['sitehome', 'myhome', 'mycourses', 'calendar', 'privatefiles', 'contentbank'] as $item) {
            unset_config('coursenavdrawer' . $item, 'theme_gcweb');
        }

        upgrade_plugin_savepoint(true, 2026121502, 'theme', 'gcweb');
    }

    if ($oldversion < 2026121503) {
        // Course index default: Moodle 5 already opens it until the user closes it.
        unset_config('navdraweropen', 'theme_gcweb');

        upgrade_plugin_savepoint(true, 2026121503, 'theme', 'gcweb');
    }

    if ($oldversion < 2026121700) {
        // The theme styles are now compiled with the raw SCSS settings. Turn off saved SCSS that
        // would stop them from compiling, so the site doesn't lose the GCWeb look.
        \theme_gcweb\local\raw_scss::disable_broken();

        upgrade_plugin_savepoint(true, 2026121700, 'theme', 'gcweb');
    }

    if ($oldversion < 2026121902) {
        // Hide local login: Moodle's own "Display manual login form" setting does the same thing. Turn that off
        // when the theme setting was on, so the login page doesn't change.
        if (!empty(get_config('theme_gcweb', 'hidelocallogin'))) {
            set_config('showloginform', 0);
        }
        unset_config('hidelocallogin', 'theme_gcweb');

        upgrade_plugin_savepoint(true, 2026121902, 'theme', 'gcweb');
    }

    if ($oldversion < 2026122400) {
        // Rename the default colour scheme value from 'applications' to 'gcweb'.
        if (get_config('theme_gcweb', 'colourscheme') === 'applications') {
            set_config('colourscheme', 'gcweb', 'theme_gcweb');
        }

        upgrade_plugin_savepoint(true, 2026122400, 'theme', 'gcweb');
    }

    return true;
}
