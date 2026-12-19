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
 * Settings for header.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// This line protects the file from being accessed by a URL directly.
defined('MOODLE_INTERNAL') || die;

// General settings.
$page = new admin_settingpage($themename . '_header', get_string('header', $themename));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('showprofilelink', 0); // No.
    $setdefault('showlogoutlink', 0); // No.
    $setdefault('showsignon', 1); // Yes.
    $setdefault('showregister', 1); // Yes.
    $setdefault('showaccountsettings', 1); // Yes.
    $setdefault('titlesitename', 0); // No.
    $setdefault('showsearch', 1); // Yes.
    $setdefault('primarynavitems', implode(',', \theme_gcweb\output\navigation::PRIMARY_ITEMS)); // All.
    $setdefault('mainmenumore', 1); // Yes.
    $setdefault('showhomebreadcrumbs', 1); // Yes.
    $setdefault('prebreadcrumbs', ''); // None.
}

// Add site name to Page Titles (title).
$name = $themename . '/titlesitename';
$title = get_string('titlesitename', $themename);
$description = get_string('titlesitename_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Site type indicator.
$name = $themename . '/sitetype';
$title = get_string('sitetype' , $themename);
$description = get_string('sitetype_desc', $themename);
$choices = [];
$choices[''] =  get_string('sitetype-prod', $themename);
$choices['sitetype-test'] = get_string('sitetype-test', $themename);
$choices['sitetype-dev'] = get_string('sitetype-dev', $themename);
$choices['sitetype-qa'] = get_string('sitetype-qa', $themename);
$choices['sitetype-staging'] = get_string('sitetype-staging', $themename);
$default = '';
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Alternate logos that replace the Government of Canada signature, each followed by the name in it for screen readers.
// The file area has the same name as the logo setting.
require_once(__DIR__ . '/../lib.php');
foreach (['en', 'fr'] as $lang) {
    $logo = 'alternatelogo' . $lang;
    $name = $themename . '/' . $logo;
    $title = get_string($logo, $themename);
    $description = get_string($logo . '_desc', $themename);
    $options = ['maxfiles' => 1, 'accepted_types' => ['web_image']];
    $setting = new admin_setting_configstoredfile($name, $title, $description, $logo, 0, $options);
    $setting->set_updatedcallback('theme_gcweb_alternate_logo_updated');
    $page->add($setting);

    $logoname = 'alternatelogoname' . $lang;
    $name = $themename . '/' . $logoname;
    $title = get_string($logoname, $themename);
    $description = get_string($logoname . '_desc', $themename);
    $page->add(new admin_setting_configtext($name, $title, $description, '', PARAM_TEXT));
}

// User menu: Show Profile link.
$name = $themename . '/showumprofilelink';
$title = get_string('showumprofilelink', $themename);
$description = get_string('showumprofilelink_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// User menu: Show Log out link.
$name = $themename . '/showumlogoutlink';
$title = get_string('showumlogoutlink', $themename);
$description = get_string('showumlogoutlink_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show Sign-on button.
$name = $themename . '/showsignon';
$title = get_string('showsignon', $themename);
$description = get_string('showsignon_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show Register button.
$name = $themename . '/showregister';
$title = get_string('showregister', $themename);
$description = get_string('showregister_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show Account Settings button.
$name = $themename . '/showaccountsettings';
$title = get_string('showaccountsettings', $themename);
$description = get_string('showaccountsettings_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show Course Search field.
$name = $themename . '/showsearch';
$title = get_string('showsearch', $themename);
$description = get_string('showsearch_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Main menu items that Moodle adds. Custom menu items are not affected.
$name = $themename . '/primarynavitems';
$title = get_string('primarynavitems', $themename);
$description = get_string('primarynavitems_desc', $themename);
$choices = [
    'home' => get_string('home'),
    'myhome' => get_string('myhome'),
    'mycourses' => get_string('mycourses'),
    'calendar' => get_string('calendar', 'calendar'),
    'siteadminnode' => get_string('administrationsite'),
];
$default = array_fill_keys(\theme_gcweb\output\navigation::PRIMARY_ITEMS, 1);
$setting = new admin_setting_configmulticheckbox($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Move main menu items that do not fit into a "More" menu.
$name = $themename . '/mainmenumore';
$title = get_string('mainmenumore', $themename);
$description = get_string('mainmenumore_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show Home Breadcrumbs.
$name = $themename . '/showhomebreadcrumbs';
$title = get_string('showhomebreadcrumbs', $themename);
$description = get_string('showhomebreadcrumbs_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Pre-breadcrumbs.
$name = $themename . '/prebreadcrumbs';
$title = get_string('prebreadcrumbs', $themename);
$description = get_string('prebreadcrumbs_desc', $themename);
$default = '';
$setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_RAW);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// First breadcrumb: hide it, "Home" or the site name.
$name = $themename . '/breadcrumbhome';
$title = get_string('breadcrumbhome', $themename);
$description = get_string('breadcrumbhome_desc', $themename);
$choices = [
    \theme_gcweb\output\breadcrumbs::HOME_HIDE => get_string('breadcrumbhomehide', $themename),
    \theme_gcweb\output\breadcrumbs::HOME_SHOW => get_string('breadcrumbhomehome', $themename),
    \theme_gcweb\output\breadcrumbs::HOME_SITENAME => get_string('breadcrumbhomesitename', $themename),
];
$default = \theme_gcweb\output\breadcrumbs::HOME_SITENAME;
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$page->add($setting);

// Show the current page at the end of the breadcrumbs.
$name = $themename . '/breadcrumbcurrentpage';
$title = get_string('breadcrumbcurrentpage', $themename);
$description = get_string('breadcrumbcurrentpage_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$page->add($setting);

// Add the page after definiting all the settings!
$settings->add($page);
