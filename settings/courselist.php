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
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc. <https://www.tngconsulting.ca>
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

// Course listing settings.
$page = new admin_settingpage($themename . '_courselists', get_string('courselistsettings', 'theme_gcweb'));

// Initialize missing settings with defaults, or reset all settings when requested.
if (empty(get_config($themename, 'init')) || $resettheme) {
    $setdefault('courselistlayout', 1); // Cards.
    $setdefault('filtercoursesbylang', '0'); // No.
    $setdefault('cardsummary', 1); // Short course summary.
    $setdefault('cardcustomfields', 1); // Show card custom fields.
    $setdefault('cardcontacts', 1); // Show card contacts (e.g. teachers).
    $setdefault('cardaspect', '66.6%'); // Card course 3:2 image aspect ratio.
    $setdefault('cardimage', 1); // Show card course image.
    $setdefault('cardbutton', '0'); // No course button.
    $setdefault('filtertag', ''); // No filtering of course list.
}

// Course List Display Styles
// Note: If you modify the list of layouts, you must change the language file, settings/general.php,
// scss/gcweb/_cards.scss, scss/gcweb/_course-list-legacy.scss and classes/output/course_renderer.php.

// Course Listing.
$name = $themename . '/courselisting';
$title = '';
$description = get_string('courselistsettings_desc', $themename);
$setting = new admin_setting_heading($name, $title, $description);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Course Layout.
$name = $themename . '/courselistlayout';
$title = get_string('courselistlayout' , $themename);
$description = get_string('courselistlayout_desc', $themename);
$choices = [];
for ($cnt = -3; $cnt <= 5; $cnt++) {
    $choices[$cnt] = get_string('courselistlayout' . $cnt, $themename);
}
$default = get_string('courselistlayout0', $themename);
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Card header.
$name = $themename . '/cardheader';
$title = get_string('cardheader', $themename);
$description = get_string('cardheader_desc', $themename);
$choices = [];
for ($cnt = 0; $cnt <= 2; $cnt++) {
    $choices[$cnt] = get_string('cardheaderopt' . $cnt, $themename);
}
$default = 0; // None.
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Card image aspect ratio.
$name = $themename . '/cardaspect';
$title = get_string('cardaspect', $themename);
$description = get_string('cardaspect_desc', $themename);
$choices = [];
$choices['300%'] = '1:3';
$choices['233%'] = '9:21';
$choices['200%'] = '1:2';
$choices['178%'] = '9:16';
$choices['161.8%'] = '1:1.618';
$choices['150%'] = '2:3';
$choices['133%'] = '3:4';
$choices['125%'] = '4:5';
$choices['100%'] = '1:1';
$choices['80%'] = '5:4';
$choices['75%'] = '4:3';
$choices['66.6%'] = '3:2';
$choices['61.8%'] = '1.618:1';
$choices['56.2%'] = '16:9';
$choices['50%'] = '2:1';
$choices['42%'] = '21:9';
$choices['33%'] = '3:1';
$default = '66.6%';
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show card image.
$name = $themename . '/cardimage';
$title = get_string('cardimage', $themename);
$description = get_string('cardimage_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show card category.
$name = $themename . '/cardcategory';
$title = get_string('cardcategory', $themename);
$description = get_string('cardcategory_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Course summary length.
$name = $themename . '/cardsummary';
$title = get_string('cardsummary', $themename);
$description = get_string('cardsummary_desc', $themename);
$choices = [];
for ($cnt = 0; $cnt <= 3; $cnt++) {
    $choices[$cnt] = get_string('cardsummaryopt' . $cnt, $themename);
}
$default = 1; // Short.
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show card contacts.
$name = $themename . '/cardcontacts';
$title = get_string('cardcontacts', $themename);
$description = get_string('cardcontacts_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show card custom fields.
$name = $themename . '/cardcustomfields';
$title = get_string('cardcustomfields', $themename);
$description = get_string('cardcustomfields_desc', $themename);
$default = 1;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show card button.
$name = $themename . '/cardbutton';
$title = get_string('cardbutton', $themename);
$description = get_string('cardbutton_desc', $themename);
$choices = [];
$choices['0'] = get_string('cardbuttonnone', $themename);
$choices['btn-link'] = get_string('cardbuttonlink', $themename);
$choices['btn-primary btn-sm'] = get_string('cardbuttonprimary', $themename);
$choices['btn-outline-primary btn-sm'] = get_string('cardbuttonprimaryoutline', $themename);
$choices['btn-default btn-sm'] = get_string('cardbuttondefault', $themename);
$choices['btn-outline-default btn-sm'] = get_string('cardbuttondefaultoutline', $themename);
$choices['btn-secondary btn-sm'] = get_string('cardbuttonsecondary', $themename);
$choices['btn-outline-secondary btn-sm'] = get_string('cardbuttonsecondaryoutline', $themename);
$choices['btn-outline-light btn-sm'] = get_string('cardbuttonlight', $themename);
$choices['btn-outline-light btn-sm'] = get_string('cardbuttonlightoutline', $themename);
$choices['btn-info btn-sm'] = get_string('cardbuttoninfo', $themename);
$choices['btn-outline-info btn-sm'] = get_string('cardbuttoninfooutline', $themename);
$choices['btn-success btn-sm'] = get_string('cardbuttonsuccess', $themename);
$choices['btn-outline-success btn-sm'] = get_string('cardbuttonsuccessoutline', $themename);
$choices['btn-warning btn-sm'] = get_string('cardbuttonwarning', $themename);
$choices['btn-outline-warning btn-sm'] = get_string('cardbuttonwarningoutline', $themename);
$choices['btn-danger btn-sm'] = get_string('cardbuttondanger', $themename);
$choices['btn-outline-danger btn-sm'] = get_string('cardbuttondangeroutline', $themename);
$choices['btn-dark'] = get_string('cardbuttondark', $themename);
$choices['btn-dark outline'] = get_string('cardbuttondarkoutline', $themename);
$default = '0'; // None.
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Show progress.
$name = $themename . '/cardprogress';
$title = get_string('cardprogress', $themename);
$description = get_string('cardprogress_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Card Footer.
$name = $themename . '/cardfooter';
$title = get_string('cardfooter', $themename);
$description = get_string('cardfooter_desc', $themename);
$choices = [];
for ($cnt = 0; $cnt <= 5; $cnt++) {
    $choices[$cnt] = get_string('cardfooteropt' . $cnt, $themename);
}
$default = 0; // None.
$setting = new admin_setting_configselect($name, $title, $description, $default, $choices);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Front Page/Home Page Course List Tag Filter.
$name = $themename . '/filtercoursesbytag';
$title = get_string('filtercoursesbytag', $themename);
$description = get_string('filtercoursesbytag_desc', $themename);
$default = '';
$setting = new admin_setting_configtext($name, $title, $description, $default, PARAM_TEXT);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Filter out courses in course lists and search results whose forced language, if set, does not match the current language.
$name = $themename . '/filtercoursesbylang';
$title = get_string('filtercoursesbylang', $themename);
$description = get_string('filtercoursesbylang_desc', $themename);
$default = 0;
$setting = new admin_setting_configcheckbox($name, $title, $description, $default);
$setting->set_updatedcallback('theme_reset_all_caches');
$page->add($setting);

// Add the page after definiting all the settings!
$settings->add($page);
