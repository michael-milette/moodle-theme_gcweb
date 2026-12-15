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
 * Nav Drawer Settings.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Nav Drawer settings.
$page = new admin_settingpage($themename . '_navdrawer', get_string('navdrawersettings', 'theme_gcweb'));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('shownavdrawer', 1); // Yes.
    $setdefault('navdraweropen', 'true'); // Open.
}

// Show Nav Drawer to Students.
$name = $themename . '/shownavdrawer';
$title = get_string('shownavdrawer', $themename);
$description = get_string('shownavdrawer_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Nav Drawer should be open by default?
$name = $themename . '/navdraweropen';
$title = get_string('navdraweropen', $themename);
$description = get_string('navdraweropen_desc', $themename);
$default = 'true';
$choices = array('true' => get_string('resourcedisplayopen'), '' => get_string('closebuttontitle'));
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);


// Add the page after defining all the settings!
$settings->add($page);
