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
 * Frontpage settings.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Frontpage settings.
$page = new admin_settingpage($themename . '_frontpage', get_string('tabfrontpage', $themename));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('showhometitle', 1); // Yes.
    $setdefault('hometitle', ''); // Home.
    $setdefault('hidefrontpagelinkstopages', 0); // No.
    $setdefault('hideconditionallyhidden', 0); // No.
    $setdefault('homesecondarynav', \theme_gcweb\output\navigation::HOMENAV_EDITING); // Only when editing.
}

// Show Front Page/Home Page Title (h1).
$name = $themename . '/showhometitle';
$title = get_string('showhometitle', $themename);
$description = get_string('showhometitle_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Front Page/Home Page Title/heading (h1).
$name = $themename . '/hometitle';
$title = get_string('hometitle', $themename);
$description = get_string('hometitle_desc', $themename);
$default = get_string('home');
$setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Hide Front Page/Home Page links to pages.
$name = $themename . '/hidefrontpagelinkstopages';
$title = get_string('hidefrontpagelinkstopages', $themename);
$description = get_string('hidefrontpagelinkstopages_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Hide Front Page/Home Page conditionally hidden activities.
$name = $themename . '/hideconditionallyhidden';
$title = get_string('hideconditionallyhidden', $themename);
$description = get_string('hideconditionallyhidden_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Front Page/Home Page secondary navigation (Home, Settings, Participants...).
$name = $themename . '/homesecondarynav';
$title = get_string('homesecondarynav', $themename);
$description = get_string('homesecondarynav_desc', $themename);
$default = \theme_gcweb\output\navigation::HOMENAV_EDITING;
$choices = [];
foreach (['always', 'managers', 'editing', 'never'] as $choice) {
    $choices[$choice] = get_string('homesecondarynav' . $choice, $themename);
}
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Add the page after defining all the settings!
$settings->add($page);
