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
 * WET-BOEW GCWeb theme library.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// This line protects the file from being accessed by a URL directly.
defined('MOODLE_INTERNAL') || die();

// We will add callbacks here as we add features to our theme.

/**
 * Prepare a page that uses this theme, before any output.
 *
 * Keeps the leading zero on day numbers in dates (for example 2022-10-05), as this theme always has.
 * A $CFG->nofixday value set in Moodle's config.php takes priority.
 * Also adds support for the moodle-local_accessibilitytool plugin, if available.
 *
 * @param moodle_page $page Moodle page object
 */
function theme_gcweb_page_init(moodle_page $page) {
    global $CFG;

    if (!isset($CFG->nofixday)) {
        $CFG->nofixday = true;
    }

    if (file_exists($CFG->dirroot . "/local/accessibilitytool/lib.php")) {
        require_once($CFG->dirroot . "/local/accessibilitytool/lib.php");
        local_accessibilitytool_page_init($page);
    }
}

/**
 * Post process the CSS tree.
 *
 * @param string $tree The CSS tree.
 * @param theme_config $theme The theme config object.
 */
function theme_gcweb_css_tree_post_processor($tree, $theme) {
    $prefixer = new theme_gcweb\autoprefixer($tree);
    $prefixer->prefix();
}

/**
 * Get SCSS to prepend: the colours of the chosen colour scheme.
 *
 * Boost's callback runs first and adds "Raw initial SCSS", so an administrator can still override any colour there.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_gcweb_get_pre_scss($theme) {
    return \theme_gcweb\local\colour_scheme::get_scss($theme->settings);
}

/**
 * Inject additional SCSS.
 *
 * Returns the CSS that hides the profile fields and front page items turned off in the theme settings.
 * The "Raw SCSS" setting is not added here: Boost's callback, which runs first, already adds it.
 *
 * @param theme_config $theme The theme config object.
 * @return string
 */
function theme_gcweb_get_extra_scss($theme) {
    global $CFG;

    $customcss = '';

    //
    // Hide User Profile Fields.
    //

    // Section: General.
    if (empty($theme->settings->showprofileemaildisplay)) {
        $customcss .= '#fitem_id_maildisplay,'; // Email display.
    }
    if (empty($theme->settings->showprofilecity)) {
        $customcss .= '#fitem_id_city,'; // City.
    }
    if (empty($theme->settings->showprofilecountry)) {
        $customcss .= '#fitem_id_country,'; // Country.
    }
    if (empty($theme->settings->showprofiletimezone)) {
        $customcss .= '#fitem_id_timezone,'; // Timezone.
    }
    if (empty($theme->settings->showprofiledescription)) {
        $customcss .= '#fitem_id_description_editor,'; // Description.
    }

    // Section: User Picture.
    if (empty($theme->settings->showprofilepictureofuser)) {
        $customcss .= 'id_moodle_picture,';
    }

    // Section: Additional Names.
    if (empty($theme->settings->showprofileadditionalnames)) {
        $customcss .= 'id_moodle_additional_names,';
    }

    // Section: Interests.
    if (empty($theme->settings->showprofileinterests)) {
        $customcss .= 'id_moodle_interests,';
    }

    // Section: Optional.
    if (empty($theme->settings->showprofileoptional)) {
        $customcss .= 'id_moodle_optional,';
    }
    if ($CFG->branch < 311) {
        if (empty($theme->settings->showprofilewebpage)) {
            $customcss .= '#fitem_id_url,'; // Web Page.
        }
        if (empty($theme->settings->showprofileicqnumber)) {
            $customcss .= '#fitem_id_icq,'; // ICQ.
        }
        if (empty($theme->settings->showprofileskypeid)) {
            $customcss .= '#fitem_id_skype,'; // Skype.
        }
        if (empty($theme->settings->showprofileaimid)) {
            $customcss .= '#fitem_id_aim,'; // AIM.
        }
        if (empty($theme->settings->showprofileyahooid)) {
            $customcss .= '#fitem_id_yahoo,'; // Yahoo.
        }
        if (empty($theme->settings->showprofilemsnid)) {
            $customcss .= '#fitem_id_msn,'; // MSN.
        }
        $cnt = 6;
    } else {
        $cnt = 1;
    }
    if (empty($theme->settings->showprofileidnumber)) {
        $customcss .= '#fitem_id_idnumber,'; // ID number.
    }
    if (empty($theme->settings->showprofileinstitution)) {
        $customcss .= '#fitem_id_institution,'; // Institution.
    }
    if (empty($theme->settings->showprofiledepartment)) {
        $customcss .= '#fitem_id_department,'; // Department.
    }
    if (empty($theme->settings->showprofilephone1)) {
        $customcss .= '#fitem_id_phone1,'; // Phone.
    }
    if (empty($theme->settings->showprofilephone2)) {
        $customcss .= '#fitem_id_phone2,'; // Mobile phone.
    }
    if (empty($theme->settings->showprofileaddress)) {
        $customcss .= '#fitem_id_address,'; // Address.
    }

    // Hide links to Moodle page activities unless in edit mode on the front page.
    if (!empty($theme->settings->hidefrontpagelinkstopages)) {
        $customcss .= '#page-site-index:not(.editing) #page-content .modtype_page,';
    }

    // Completely hide conditionally hidden activities unless in edit mode on the front page.
    if (!empty($theme->settings->hideconditionallyhidden)) {
        $customcss .= '#page-site-index:not(.editing) .section .conditionalhidden,';
        $customcss .= '#page-site-index:not(.editing) .section .isrestricted,';
    }

    // Automatically hide guest login button if Auto-login Guests is enabled and Guest Login button is visible.
    if (!empty($CFG->autologinguests) && !empty($CFG->guestloginbutton)) {
        $customcss .= '#guestlogin,';
    }

    // If there is something to hide, hide it.
    if (!empty($customcss)) {
        $customcss .= ' displaynone {display: none;}';
    }

    return $customcss;
}

/**
 * Serves any files associated with the theme settings.
 *
 * @param stdClass $course
 * @param stdClass $cm
 * @param context $context
 * @param string $filearea
 * @param array $args
 * @param bool $forcedownload
 * @param array $options
 * @return bool
 */
function theme_gcweb_pluginfile($course, $cm, $context, $filearea, $args, $forcedownload, array $options = array()) {
    $fileareas = ['logo', 'backgroundimage', 'alternatelogoen', 'alternatelogofr'];
    if ($context->contextlevel == CONTEXT_SYSTEM && in_array($filearea, $fileareas, true)) {
        $theme = theme_config::load('gcweb');
        // By default, theme files must be cache-able by both browsers and proxies.
        if (!array_key_exists('cacheability', $options)) {
            $options['cacheability'] = 'public';
        }
        return $theme->setting_file_serve($filearea, $args, $forcedownload, $options);
    } else {
        send_file_not_found();
    }
}

/**
 * Called when an alternate logo is saved. Stores the logo's size, so the header can make room for it, and resets the theme caches.
 *
 * The size is saved in the {setting}width and {setting}height settings, or removed when there is no logo.
 *
 * @param string $fullname Full name of the admin setting, such as s_theme_gcweb_alternatelogoen.
 */
function theme_gcweb_alternate_logo_updated(string $fullname): void {
    $setting = preg_replace('/^s_theme_gcweb_/', '', $fullname);
    if (in_array($setting, ['alternatelogoen', 'alternatelogofr'], true)) {
        $contextid = context_system::instance()->id;
        $files = get_file_storage()->get_area_files($contextid, 'theme_gcweb', $setting, 0, 'sortorder', false);
        $file = reset($files);
        $imageinfo = $file ? $file->get_imageinfo() : false;
        if (!empty($imageinfo['width']) && !empty($imageinfo['height'])) {
            set_config($setting . 'width', (int) $imageinfo['width'], 'theme_gcweb');
            set_config($setting . 'height', (int) $imageinfo['height'], 'theme_gcweb');
        } else {
            unset_config($setting . 'width', 'theme_gcweb');
            unset_config($setting . 'height', 'theme_gcweb');
        }
    }
    theme_reset_all_caches();
}

/**
 * Returns the main SCSS content.
 *
 * The GCWeb variables that Bootstrap needs (scss/gcweb/_pre.scss), Boost's main SCSS (its default preset:
 * Bootstrap and Moodle's styles), then the GCWeb styles
 * in scss/gcweb.scss.
 *
 * @param theme_config $theme The theme config object.
 * @return string All fixed Sass for this theme.
 */
function theme_gcweb_get_main_scss_content($theme) {
    require_once(core_component::get_component_directory('theme_boost') . '/lib.php');

    return "@import \"gcweb/pre\";\n" . theme_boost_get_main_scss_content($theme) . "\n@import \"gcweb\";\n";
}
