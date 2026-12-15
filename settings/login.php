<?php
// This file is part of the GCWeb theme for Moodle - https://moodle.org/
//
// GCWeb is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// GCWeb is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Login settings.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Login settings.
$page = new admin_settingpage($themename . '_login', get_string('tablogin', $themename));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('hidelocallogin', 0); // No.
    $setdefault('confirmlogout', 0); // No.
    $setdefault('alternatelogouturl', ''); // None.
}

// Hide local login form on login page.
$name = $themename . '/hidelocallogin';
$title = get_string('hidelocallogin', $themename);
$description = get_string('hidelocallogin_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Enable logout confirmation screen.
$name = $themename . '/confirmlogout';
$title = get_string('confirmlogout', $themename);
$description = get_string('confirmlogout_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Custom alternate logout URL - only applicable for accounts other than Manual and Email-based self-registration.
$name = $themename . '/alternatelogouturl';
$title = get_string('alternatelogouturl', $themename);
$description = get_string('alternatelogouturl_desc', $themename);
$default = '';
$setting = new admin_setting_configtext($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Add the page after defining all the settings!
$settings->add($page);
