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
 * WET-BOEW GCWeb theme config.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// This line protects the file from being accessed by a URL directly.
defined('MOODLE_INTERNAL') || die();

// Variable $THEME is defined before this page is included and we can define settings by adding properties to this global object.

// The first setting we need is the name of the theme. This should be the last part of the component name, and the same
// as the directory name for our theme.
$THEME->name = 'gcweb';

// Stylesheets are built from SCSS rather than static CSS files.
$THEME->sheets = [];
$THEME->editor_sheets = [];

// Inherit layouts, templates, styles and settings from Boost.
$THEME->parents = ['boost'];

// Keep empty so Moodle does not load legacy YUI CSS modules.
$THEME->yuicssmodules = [];

// Use the overridden renderer factory so this theme can override core renderers.
$THEME->rendererfactory = 'theme_overridden_renderer_factory';

// No blocks are required on every page.
$THEME->requiredblocks = '';

// Use Boost's "Add a block" placement.
$THEME->addblockposition = BLOCK_ADDBLOCK_POSITION_FLATNAV;

$THEME->iconsystem = \core\output\icon_system::FONTAWESOME;

// Show Moodle's "Edit mode" switch in the application bar instead of "Turn editing on" and "Customise this page" buttons.
$THEME->haseditswitch = true;

// The page heading (H1) is already the activity name, so the activity header doesn't repeat it (as in Boost).
$THEME->activityheaderconfig = [
    'notitle' => true,
];

// This is the function that returns the SCSS source for the main file in our theme.
$THEME->scss = function($theme) {
    return theme_gcweb_get_main_scss_content($theme);
};
// Adds the colours of the chosen colour scheme, after Boost's callback adds "Raw initial SCSS".
$THEME->prescsscallback = 'theme_gcweb_get_pre_scss';
// Adds the CSS that the theme settings generate. Raw initial SCSS and raw SCSS are added by Boost's callbacks.
$THEME->extrascsscallback = 'theme_gcweb_get_extra_scss';

// Page layouts and their block regions.
$THEME->layouts = [
    // Most backwards compatible layout without the blocks - this is the layout used by default.
    'base' => array(
        'file' => 'columns.php',
        'regions' => [],
    ),
    // Standard layout with blocks, this is recommended for most pages with general information.
    'standard' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
    ),
    // Main course page.
    'course' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
    ),
    'coursecategory' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
    ),
    // Part of course, typical for modules - default page layout if $cm specified in require_login().
    'incourse' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
    ),
    // The site home page.
    'frontpage' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
    ),
    // Server administration scripts.
    'admin' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ),
    // My dashboard page.
    'mydashboard' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre', 'content-pre', 'content-post'],
        'defaultregion' => 'side-pre',
        'options' => ['nocontextheader' => false],
    ),
    // My courses page.
    'mycourses' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ),
    // My public page.
    'mypublic' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ),
    'login' => array(
        'file' => 'columns.php',
        'regions' => [],
        'options' => ['nonavbar' => true],
    ),
    // The pagelayout used for reports.
    'report' => array(
        'file' => 'columns.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre',
    ),

    // Pages that appear in pop-up windows - no navigation, no blocks, no header.
    'popup' => array(
        'theme' => 'boost',
        'file' => 'columns1.php',
        'regions' => [],
        'options' => ['nofooter' => true, 'nonavbar' => true],
    ),
    // No blocks and minimal footer - used for legacy frame layouts only!
    'frametop' => array(
        'theme' => 'boost',
        'file' => 'columns1.php',
        'regions' => [],
        'options' => ['nofooter' => true, 'nocoursefooter' => true]
    ),
    // Embeded pages, like iframe/object embeded in moodleform - it needs as much space as possible.
    'embedded' => array(
        'file' => 'embedded.php',
        'regions' => [],
    ),
    // Used during upgrade and install, and for the 'This site is undergoing maintenance' message.
    // This must not have any blocks, links, or API calls that would lead to database or cache interaction.
    // Please be extremely careful if you are modifying this layout.
    'maintenance' => array(
        'file' => 'maintenance.php',
        'regions' => []
    ),
    // The pagelayout used when a redirection is occuring.
    'redirect' => array(
        'theme' => 'boost',
        'file' => 'embedded.php',
        'regions' => [],
    ),
    // The pagelayout used for safebrowser and securewindow.
    'secure' => array(
        'theme' => 'boost',
        'file' => 'secure.php',
        'regions' => ['side-pre'],
        'defaultregion' => 'side-pre'
    )
];
