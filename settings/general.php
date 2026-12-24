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
 * General Settings.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// General settings.
$page = new admin_settingpage($themename . '_general', get_string('tabgeneral', $themename));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('unaddableblocks', 'navigation,settings,course_list'); // Same as Boost.
    $setdefault('shownavdrawer', 1); // Yes.
    $setdefault('colourscheme', \theme_gcweb\local\colour_scheme::GCWEB);
    foreach (\theme_gcweb\local\colour_scheme::CUSTOM_COLOURS as $colourname => $colourdefault) {
        $setdefault($colourname, $colourdefault);
    }
}

// Blocks left out of the "Add a block" list: Navigation, Administration and Courses, like Boost.
$name = $themename . '/unaddableblocks';
$title = get_string('unaddableblocks', 'theme_boost');
$description = get_string('unaddableblocks_desc', 'theme_boost');
$default = 'navigation,settings,course_list';
$setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
$page->add($setting);

// Show the course index to students. Users who can edit the course always see it.
$name = $themename . '/shownavdrawer';
$title = get_string('shownavdrawer', $themename);
$description = get_string('shownavdrawer_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Colour scheme: GCWeb for Applications, GC Design System colours or custom colours.
$name = $themename . '/colourscheme';
$title = get_string('colourscheme', $themename);
$description = get_string('colourscheme_desc', $themename, get_string('rawscsspre', 'theme_boost'));
$default = \theme_gcweb\local\colour_scheme::GCWEB;
$choices = \theme_gcweb\local\colour_scheme::get_choices();
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Custom colours, shown only for the custom colour scheme. The accent is also used for link text, so it needs
// enough contrast with white.
foreach (\theme_gcweb\local\colour_scheme::CUSTOM_COLOURS as $colourname => $colourdefault) {
    $name = $themename . '/' . $colourname;
    $title = get_string($colourname, $themename);
    $description = get_string($colourname . '_desc', $themename);
    $mincontrast = $colourname === 'colouraccent' ? \theme_gcweb\local\colour_scheme::MIN_TEXT_CONTRAST : 0;
    $setting = new \theme_gcweb\admin\setting_colour($name, $title, $description, $colourdefault, $mincontrast);
    $setting->set_updatedcallback('theme_reset_all_caches');
    $page->add($setting);
    // Moodle only reads dependencies from the top settings page, which here is the tabs page.
    $settings->hide_if($name, $themename . '/colourscheme', 'neq', \theme_gcweb\local\colour_scheme::CUSTOM);
}

// Experimental section: mirrors Boost's Experimental Settings tab so admins can configure colour modes here.
$name = $themename . '/experimentalheading';
$title = get_string('experimental', $themename);
$setting = new admin_setting_heading($name, $title, '');
$page->add($setting);

$name = 'theme_boost/enablecolourmodes';
$title = get_string('enablecolourmodes', 'theme_boost');
$description = get_string('enablecolourmodes_desc', 'theme_boost');
$setting = new admin_setting_configcheckbox($name, $title, $description, 0);
$page->add($setting);

$name = 'theme_boost/defaultcolourmode';
$title = get_string('defaultcolourmode', 'theme_boost');
$description = get_string('defaultcolourmode_desc', 'theme_boost');
$choices = [];
foreach (\theme_boost\colour_mode::get_modes() as $mode) {
    $choices[$mode] = get_string('colourmode:' . $mode, 'theme_boost');
}
$setting = new admin_setting_configselect($name, $title, $description, \theme_boost\colour_mode::LIGHT, $choices);
$page->add($setting);
$settings->hide_if('theme_boost/defaultcolourmode', 'theme_boost/enablecolourmodes', 'notchecked');

// Add the page after defining all the settings!
$settings->add($page);
