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
 * Main settings file.
 *
 * Based on theme_boost by MoodleHQ.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. unless otherwise noted.
 * @author     Michael Milette <www.tngconsulting.ca>
 * @license    WET-BOEW-MOODLE: https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 * @license    Moodle: https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later.
 * @license    WET-BOEW: https://github.com/wet-boew/wet-boew/blob/master/License-eng.txt MIT License.
 * @license    Government of Canada graphics: Government of Canada https://www.tbs-sct.gc.ca/fip-pcim/index-eng.asp .
 * @license    3rd party software included with WET-BOEW: Held by the respective copyright holders as noted in those files.
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// Settings have been split into separate files, one for each tab. These are called from this main settings.php file.

defined('MOODLE_INTERNAL') || die;

// Theme name.
$themename = 'theme_gcweb';

if ($ADMIN->fulltree) {
    $themename = 'theme_gcweb';
    $settings = new theme_boost_admin_settingspage_tabs('themesettinggcweb', get_string('configtitle', $themename));
    $resettheme = is_siteadmin() && optional_param('resettheme', 0, PARAM_INT) == 1 && confirm_sesskey();

    // Reset settings only after an administrator explicitly confirms the request.
    // The plugin's version is kept, so Moodle doesn't think the theme needs to be installed again.
    if ($resettheme) {
        foreach (array_keys((array) get_config($themename)) as $name) {
            if ($name !== 'version') {
                unset_config($name, $themename);
            }
        }
    }

    // Keep saved values if the initialization flag is missing; only fill unset defaults.
    $setdefault = static function (string $name, $value) use ($themename): void {
        if (get_config($themename, $name) === false) {
            set_config($name, $value, $themename);
        }
    };

    require(__DIR__ . '/settings/general.php');
    require(__DIR__ . '/settings/css.php');
    require(__DIR__ . '/settings/frontpage.php');
    require(__DIR__ . '/settings/courselist.php');
    require(__DIR__ . '/settings/profilefields.php');
    require(__DIR__ . '/settings/header.php');
    require(__DIR__ . '/settings/alerts.php');
    require(__DIR__ . '/settings/footer.php');
    require(__DIR__ . '/settings/login.php');
    require(__DIR__ . '/settings/styleguide.php');
    require(__DIR__ . '/settings/about.php');

    // First time or reset, set init flag.
    if (empty(get_config($themename, 'init')) || $resettheme) {
        set_config('init', 1, $themename);
    }
}

// Add a link to Configurable Reports (for the site home course) under Site administration > Reports when enabled.
$enabledblocks = core_plugin_manager::instance()->get_enabled_plugins('block');
if (
    !empty($enabledblocks['configurable_reports'])
    && !empty(get_config('block_configurable_reports', 'version'))
) {
    $ADMIN->add(
        'reports',
        new admin_externalpage(
            'theme_gcweb_configurablereports',
            get_string('pluginname', 'block_configurable_reports'),
            new moodle_url('/blocks/configurable_reports/managereport.php', ['courseid' => SITEID]),
            'block/configurable_reports:managereports'
        )
    );
}
