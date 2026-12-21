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
 * WET-BOEW GCWeb English language.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

// This line protects the file from being accessed by a URL directly.
defined('MOODLE_INTERNAL') || die();

/*******************************
 * Plugin specific.
 *******************************/
// The name of this plugin.
$string['pluginname'] = 'GCWeb';
$string['cachedef_problemreports'] = 'When each person last sent a "Report a problem on this page" report (limits how many they can send)';
$string['configtitle'] = 'GCWeb';
$string['gcweb:receiveproblemreports'] = 'Receive "Report a problem on this page" reports for the course';
$string['messageprovider:problemreport'] = 'Reports from the "Report a problem on this page" form';
$string['privacy:metadata:core_message'] = 'Reports sent with the "Report a problem on this page" form are delivered as Moodle notifications.';
$string['privacy:metadata:supportemail'] = 'If no one with an account can receive a "Report a problem on this page" report, it is emailed to the support email address.';
$string['privacy:metadata:supportemail:details'] = 'The problems reported and the details entered.';
$string['privacy:metadata:supportemail:fullname'] = 'The full name of the person reporting the problem, with a link to their profile.';
$string['privacy:metadata:supportemail:pageurl'] = 'The address and title of the page with the problem.';
// Description shown in the Theme Selector.
$string['choosereadme'] = '
<div class="clearfix">
  <div class="well">
    <h2>GCWeb theme</h2>
    <p><img class="img-polaroid" src="gcweb/pix/screenshot.png" alt=""></p>
  </div>
  <div class="well">
    <h2>Credits</h2>
    <h3>About</h3>
    <p>GCWeb, version [version], is a responsive Moodle LMS theme based on the GCWeb <a href="https://www.tbs-sct.gc.ca/ws-nw/index-eng.asp">Web Standards for the Government of Canada</a> and the Moodle LMS core Boost theme.</p>
    <p>Authors: Michael Milette, <a href="https://www.tngconsulting.ca">www.tngconsulting.ca</a></p>
    <h3>Bugs Report</h3>
    <p>You can report bugs using the GitHub Issue Tracker at <a href="https://github.com/wet-boew/wet-boew-moodle/issues">github.com/wet-boew/wet-boew-moodle/issues</a>.</p>
    <h3>Documentation</h3>
    <p>Documentation is available in <a href="https://github.com/wet-boew/wet-boew-moodle/">the project README file</a> and in <a href="https://github.com/wet-boew/wet-boew-moodle/wiki">the project Wiki</a>.</p>
    <h3>Demonstration</h3>
    <p>A working example of this theme is available at <a href="https://wet-boew-moodle.tngconsulting.ca">wet-boew-moodle.tngconsulting.ca</a>.</p>
    <h3>Terms and conditions of use</h3>
    <p>Unless otherwise noted, the overall GCWeb theme project, wiki content, documentation, the demonstration site, the WET-BOEW-Moodle Widgets: Working Examples course and source code are Copyright © 2016 onwards by TNG Consulting Inc. Inc.</p>
    <p>GCWeb for Moodle LMS is provided freely as open-source software. It can be redistributed and/or modified under the terms of the GNU General Public License (GPL) version 3.0. It is distributed in the hope that it will be useful. However, there is no warranty, implied or otherwise, of merchantability or fitness for any purpose. See the GNU General Public License for details.</p>
    <p>Moodle is Copyright © 1999 onwards, Martin Dougiamas with portions contributed/copyrighted by many others and all of it is provided under the terms of the GNU GPL 3.0</p>
    <p>If, for any reason, a copy of the GNU General Public License was not included with this project, you can view it online by going to: <a href="https://www.gnu.org/licenses/gpl-3.0.en.html">www.gnu.org/licenses/gpl-3.0.en.html</a></p>
    <p>The Web Experience Toolkit (WET) is covered under Crown Copyright, Government of Canada, and is distributed under the MIT License: <a href="https://wet-boew.github.io/v4.0-ci/License-en.html">wet-boew.github.io/v4.0-ci/License-en.html</a></p>
    <p>The Canada wordmark and related graphics associated with this distribution are protected under trademark law and copyright law. No permission is granted to use them outside the parameters of the Government of Canada\'s corporate identity program. For more information, see <a href="https://www.tbs-sct.gc.ca/fip-pcim/index-eng.asp">www.tbs-sct.gc.ca/fip-pcim/index-eng.asp</a>.</p>
    <p>Copyright title to all 3rd party software distributed with this theme is held by the respective copyright holders as noted in those files. You are asked to read the 3rd Party Licenses referenced with those assets.</p>
    <p>The above copyright notices and attributions shall be included in all copies or portions of the software.</p>
  </div>
</div>';
// Block regions available in this theme.
$string['region-side-pre'] = 'Left';   // Actually top right.
$string['region-side-post'] = 'Right'; // Actually bottom right.
$string['region-content-pre'] = 'Top';
$string['region-content-post'] = 'Bottom';

/********************************************
 * WET-BOEW-Moodle GCWeb Theme Settings.
 ********************************************/

//
// General tab (Unneeded blocks uses strings from the Boost theme).
//
$string['tabgeneral'] = 'General';
$string['shownavdrawer'] = 'Show course index to students';
$string['shownavdrawer_desc'] = 'Show or hide the course index and its button to students and other users who cannot edit the course. Users who can edit the course always see it.';
$string['colouraccent'] = 'Accent colour';
$string['colouraccent_desc'] = 'Colour of links, primary buttons, the line under an open menu and the current item in Moodle\'s navigation. It is also used for link text, so it must have a contrast of at least 4.5:1 with white.';
$string['colourappbar'] = 'Site name band colour';
$string['colourappbar_desc'] = 'Background colour of the band with the site name and the account buttons. The text colour, white or dark, is chosen for you.';
$string['colourcourseindex'] = 'Course index colour';
$string['colourcourseindex_desc'] = 'Background colour of the course index drawer. The text colour, white or dark, is chosen for you.';
$string['colourinvalid'] = 'Enter a colour as a hexadecimal value, for example #26374a.';
$string['colourlowcontrast'] = 'This colour has a contrast of {$a->contrast}:1 with white. Choose a darker colour with a contrast of at least {$a->minimum}:1, so links are easy to read.';
$string['colourmenu'] = 'Menu band colour';
$string['colourmenu_desc'] = 'Background colour of the main menu band and its menus. The text colour, white or dark, is chosen for you.';
$string['colourscheme'] = 'Colour scheme';
$string['colourscheme_desc'] = 'Colours of the header, menus, course index, links and buttons. Content in courses keeps its own colours.<ul><li><strong>GCWeb for Applications</strong>: the colours of the Government of Canada Web template for applications.</li><li><strong>GC Design System colours</strong>: a lighter look, with the colours of the GC Design System.</li><li><strong>Custom colours</strong>: choose 4 colours, for example for an intranet.</li></ul>Colours set in "{$a}" on the Advanced tab override the colour scheme.';
$string['colourschemeapplications'] = 'GCWeb for Applications';
$string['colourschemecustom'] = 'Custom colours';
$string['colourschemegcds'] = 'GC Design System colours';

//
// Frontpage tab.
//
$string['tabfrontpage'] = 'Frontpage';
$string['showhometitle'] = 'Show title on Front page';
$string['showhometitle_desc'] = 'Show the page title on the Front page. If unchecked, title will be hidden.';
$string['hometitle'] = 'Custom heading on Front Page';
$string['hometitle_desc'] = 'Specify a custom heading for the Front Page. Does not affect the page title tag.';
$string['hidefrontpagelinkstopages'] = 'Hide links to pages on Front Page';
$string['hidefrontpagelinkstopages_desc'] = 'If enabled, links to pages on the Front Page will be hidden unless editing is on.';
$string['hideconditionallyhidden'] = 'Hide hidden activities on Front Page';
$string['hideconditionallyhidden_desc'] = 'Conditionally hidden Front Page activities will be completely hidden unless editing and this option are turned on.   ';
$string['homesecondarynav'] = 'Home page navigation';
$string['homesecondarynav_desc'] = 'Who sees the navigation menu (Home, Settings, Participants and so on) under the title on the Home page. "Site admins and managers only" means users who can edit the Home page. They see the menu even when edit mode is off.';
$string['homesecondarynavalways'] = 'On (Moodle\'s default)';
$string['homesecondarynavediting'] = 'Only when editing is on';
$string['homesecondarynavmanagers'] = 'Site admins and managers only';
$string['homesecondarynavnever'] = 'Off (never show)';

//
// Course lists tab.
//
$string['courselistsettings'] = 'Course lists';
$string['courselistsettings_desc'] = 'When viewing course listings on the Front Page, All Courses, Categories and search results, you can choose what information to include, the layout of how it is going to look, and filter courses based on language and tags.';
// Note: If you modify the list of layouts, you must change the language file, settings/general.php,
// scss/gcweb/_cards.scss, scss/gcweb/_course-list-legacy.scss and classes/output/course_renderer.php.
$string['courselistlayout'] = 'Layout';
$string['courselistlayout_desc'] = 'Choose a styles to display courses</a>.';
$string['courselistlayout-3'] = 'Twister Expandable list (name/details)';
$string['courselistlayout-2'] = 'Table list';
$string['courselistlayout-1'] = 'Cards - Masonry';
$string['courselistlayout0'] = 'Default Moodle course list (enhanced)';
$string['courselistlayout1'] = 'Cards';
$string['courselistlayout2'] = 'Cards - Overlay (top)';
$string['courselistlayout3'] = 'Cards - Overlay (bottom)';
$string['courselistlayout4'] = 'Cards - Skinny Image';
$string['courselistlayout5'] = 'Cards - Arrow to the left of course name';
$string['cardheader'] = 'Card header';
$string['cardheader_desc'] = 'Add a course header. The information you select will appear in the header instead of in the body of the card but you must still enable the field.';
$string['cardheaderopt0'] = 'None';
$string['cardheaderopt1'] = 'Category';
$string['cardheaderopt2'] = 'Course name';
$string['cardfooter'] = 'Card footer';
$string['cardfooter_desc'] = 'Add a course footer. The information you select will appear in the footer instead of in the body of the card but you must still enable the field.';
$string['cardfooteropt0'] = 'None';
$string['cardfooteropt1'] = 'Button';
$string['cardfooteropt2'] = 'Custom course fields';
$string['cardfooteropt3'] = 'Contacts';
$string['cardfooteropt4'] = 'Progress bar';
$string['cardfooteropt5'] = 'Progress bar/Button';
$string['cardaspect'] = 'Course image aspect ratio';
$string['cardaspect_desc'] = 'The aspect ratio of the image\'s width to its height. Choosing the right ratio will make your course images fit better in the course cards on the Home page, course category pages and the Dashboard (Course overview, Card view). Not applicable to all layout formats.';
$string['cardimage'] = 'Course image';
$string['cardimage_desc'] = 'Show course\'s image when displaying course listings. Not applicable to all layout formats.';
$string['cardcategory'] = 'Category';
$string['cardcategory_desc'] = 'Show course\'s category. Not applicable to category pages.';
$string['cardsummary'] = 'Summary';
$string['cardsummary_desc'] = 'How much of each course\'s summary to show. Short and Medium show the first lines of long summaries, followed by a "Show more" button that reveals the rest. Screen readers can always read the whole summary. Not applicable to all layout formats.';
$string['cardsummaryopt0'] = 'None';
$string['cardsummaryopt1'] = 'Short (4 lines)';
$string['cardsummaryopt2'] = 'Medium (8 lines)';
$string['cardsummaryopt3'] = 'Full length';
$string['cardcustomfields'] = 'Custom fields';
$string['cardcustomfields_desc'] = 'Show course\'s custom fields. Not applicable to all layout formats and only appears if custom fields exist.';
$string['cardcontacts'] = 'Course contacts';
$string['cardcontacts_desc'] = 'Show course\'s contacts (e.g. teachers). Not applicable to all layout formats and only appears if teachers have been assigned to the course.';
$string['cardprogress'] = 'Progress';
$string['cardprogress_desc'] = 'Show the progress bar if completion tracking is enabled and user is enrolled in the course. Not applicable to all layout formats.';
$string['cardbutton'] = 'Button';
$string['cardbutton_desc'] = 'Show Enter/More-info button. Not applicable to all layout formats.';
$string['cardbuttonnone'] = 'None';
$string['cardbuttonlink'] = 'Link';
$string['cardbuttonprimary'] = 'Primary';
$string['cardbuttonprimaryoutline'] = 'Primary outline';
$string['cardbuttondefault'] = 'Default';
$string['cardbuttondefaultoutline'] = 'Default outline';
$string['cardbuttonsecondary'] = 'Secondary';
$string['cardbuttonsecondaryoutline'] = 'Secondary outline';
$string['cardbuttonlight'] = 'Light';
$string['cardbuttonlightoutline'] = 'Light outline';
$string['cardbuttoninfo'] = 'Info';
$string['cardbuttoninfooutline'] = 'Info outline';
$string['cardbuttonsuccess'] = 'Success';
$string['cardbuttonsuccessoutline'] = 'Success outline';
$string['cardbuttonwarning'] = 'Warning';
$string['cardbuttonwarningoutline'] = 'Warning outline';
$string['cardbuttondanger'] = 'Danger';
$string['cardbuttondangeroutline'] = 'Danger outline';
$string['cardbuttondark'] = 'Dark';
$string['cardbuttondarkoutline'] = 'Dark outline';

$string['filtercoursesbytag'] = 'Filter courses by tag';
$string['filtercoursesbytag_desc'] = 'Filer course listings by this tag. Example, this can be used to only display <em>featured</em> courses. Only applicable to the <strong>front page</strong>';
$string['filtercoursesbylang'] = 'Filter courses by language';
$string['filtercoursesbylang_desc'] = 'Courses whose forced language, if set, does not match the current language will be filtered out from course listings and search results.';

//
// Advanced tab (the settings use strings from the Boost theme).
//
$string['tabadvanced'] = 'Advanced';
$string['rawscssdisabled'] = 'Turned off by the GCWeb theme upgrade: this SCSS stopped the theme styles from compiling. Fix it, then remove the // at the start of each line.';

//
// Profile tab (the rest are all built into Moodle).
//
$string['tabprofile'] = 'Profile';
$string['showprofile_heading'] = 'Select the sections and fields to be displayed when user\'s edit their profile.';
$string['showprofilesection_desc'] = 'Show the whole section.';

//
// Header tab.
//
$string['header'] = 'Header';
$string['sitetype'] = 'Site type indicator';
$string['sitetype_desc'] = 'Select a site type to add a top colour border to all pages. The default shows no border.';
$string['alternatelogoen'] = 'Alternate logo (English)';
$string['alternatelogoen_desc'] = 'Optional. Replaces the Government of Canada signature at the top of every page. It is also used on French pages unless there is a French alternate logo. Leave empty to show the Government of Canada signature.<br>Under the <a href="https://www.canada.ca/en/treasury-board-secretariat/services/government-communications/design-standard/government-canada-websites-design-standard-fip.html">Federal Identity Program</a>, external-facing websites must show the Government of Canada signature. Only internal-facing sites, such as intranets, can show a departmental signature. The signature must be bilingual, with English first in this logo.<br>The logo is shown at most 40 pixels high, and the header makes room for its width. SVG is recommended. Screen readers read the names set below instead of the image.';
$string['alternatelogofr'] = 'Alternate logo (French)';
$string['alternatelogofr_desc'] = 'Optional. Replaces the Government of Canada signature or the English alternate logo on French pages. The signature must be bilingual, with French first.';
$string['alternatelogonameen'] = 'Name in the alternate logo (English)';
$string['alternatelogonameen_desc'] = 'The organization name shown in English in the alternate logos, for example "Innovation, Science and Economic Development Canada". Screen readers read the name in the page language, then in the other official language. If both names are empty, screen readers read the site name.';
$string['alternatelogonamefr'] = 'Name in the alternate logo (French)';
$string['alternatelogonamefr_desc'] = 'The organization name shown in French in the alternate logos, for example "<span lang="fr">Innovation, Sciences et Développement économique Canada</span>".';
$string['sitetype-prod'] = 'Production';
$string['sitetype-test'] = 'Experimental';
$string['sitetype-dev'] = 'Development';
$string['sitetype-qa'] = 'Quality assurance';
$string['sitetype-staging'] = 'Staging';
$string['titlesitename'] = 'Add site name to title';
$string['titlesitename_desc'] = 'Add site name to title tag on each page.';
$string['showumprofilelink'] = 'Show Profile link';
$string['showumprofilelink_desc'] = 'Show or hide the Profile link in the User Menu';
$string['showumlogoutlink'] = 'Show <em>Sign out</em> link';
$string['showumlogoutlink_desc'] = 'Show or hide the Sign out link in the user menu.';
$string['showsignon'] = 'Show <em>Sign in</em> button';
$string['showsignon_desc'] = 'Show or hide the Sign in button in the header.';
$string['showregister'] = 'Show <em>Register</em> button';
$string['showregister_desc'] = 'Show or hide the Register button in the header. The button only appears when visitors can create an account, that is, when <strong>Self registration</strong> is enabled in the site\'s authentication settings. Hiding the button does not stop people from creating accounts. To stop that, set <strong>Self registration</strong> to <em>Disable</em>.';
$string['showaccountsettings'] = 'Show <em>Account Settings</em> button';
$string['showaccountsettings_desc'] = 'Show or hide the Account Settings button in the header.';
$string['showsearch'] = 'Show course search';
$string['showsearch_desc'] = 'Show or hide the course search field in the header.';
$string['primarynavitems'] = 'Moodle main menu items';
$string['primarynavitems_desc'] = 'Choose which of the links that Moodle adds to the start of the main menu are shown. This does not change the custom menu: links you added there stay, even if they have the same names. The pages themselves are not turned off. Calendar is only shown to guests. If you hide Site administration, administrators can still go to it at /admin/ or through a custom menu link. On course pages, the Nav Drawer settings can also hide some of these links.';
$string['mainmenumore'] = 'Main menu "More"';
$string['mainmenumore_desc'] = 'When the main menu has more items than fit on one line, move the extra items into a "More" menu at the end of the menu, like Moodle does. If this is off, the extra items go past the right edge of the page.';
$string['showhomebreadcrumbs'] = 'Breadcrumbs on Front Page';
$string['showhomebreadcrumbs_desc'] = 'Enable breadcrumbs on the Front Page.';
$string['prebreadcrumbs'] = 'Pre-breadcrumbs';
$string['prebreadcrumbs_desc'] = 'Add optional breadcrumbs before the site breadcrumbs. Useful if this is a sub-section of a website.<br>Example: &lt;li&gt;&lt;a href="https://example.com/"&gt;Example&lt;/a&gt;&lt;/li&gt;';
$string['breadcrumbcurrentpage'] = 'Current page in breadcrumbs';
$string['breadcrumbcurrentpage_desc'] = 'Show the current page as the last item of the breadcrumbs. Canada.ca breadcrumbs leave it out, because the page heading already shows it.';
$string['breadcrumbhome'] = 'First breadcrumb';
$string['breadcrumbhome_desc'] = 'What the first item of the breadcrumbs shows. The site name and "Home" both link to the site home page.';
$string['breadcrumbhomehide'] = 'Nothing (leave it out)';
$string['breadcrumbhomehome'] = '"Home"';
$string['breadcrumbhomesitename'] = 'Site name';

//
// Alerts tab.
//
$string['alertsettings'] = 'Alerts';
$string['alertsheadingsub'] = 'User alerts';
$string['alertsdesc'] = 'Display one or more alerts in three different styles. Remember to disable when no longer needed.';
$string['alertenable'] = 'Enable alert';
$string['alertenabledesc'] = 'Show or hide alert';
$string['alerttype'] = 'Type';
$string['alerttypedesc'] = 'Set the type of alert to best inform your users.';
$string['alertsuccess'] = 'Announcement (green)';
$string['alertinfo'] = 'Information (blue)';
$string['alertwarning'] = 'Warning (yellow)';
$string['alertdanger'] = 'Danger (red)';
$string['alerttitle'] = 'Title';
$string['alerttitledesc'] = 'Title for the alert.';
$string['alerttext'] = 'Text';
$string['alerttextdesc'] = 'Text to be displayed in your alert.';

//
// Footer tab.
//
$string['footer'] = 'Footer';
$string['showproblem'] = 'Show Report a problem on this page button';
$string['showproblem_desc'] = 'Show or hide the Report a problem on this page button. Signed-in people get a form. A problem with the content of a course goes to one group only, the first one found: the course teachers, the category teachers, the course managers, the category managers, then the site managers. To receive reports, a role must be based on Teacher or Manager and have the "Receive Report a problem on this page reports for the course" capability. Other problems, and content problems that no one can receive, go to the support contact, or to all site administrators if no support contact is set. People who are not signed in are sent to the Contact site support page.';
$string['problembuttonurl'] = 'Report a problem URL';
$string['problembuttonurl_desc'] = 'Optional. Link the Report a problem button to this address instead of showing the built-in form, for everyone.<br>Example: https://example.com/problem/';
$string['footershowmoodlelogo'] = 'Moodle branding';
$string['footershowmoodlelogo_desc'] = 'Show "Powered by Moodle" at the bottom of every page, and the Moodle logo in the footer of the site home page.';
$string['footershowmoodledocs'] = 'Moodle Docs link';
$string['footershowmoodledocs_desc'] = 'Show the Moodle Docs link in the footer. Does not apply to students.';
$string['footershowhomelink'] = 'Home link';
$string['footershowhomelink_desc'] = 'Show a link to the site home page (or to the course, on course pages) in the footer. It is not shown on the site home page itself.';
$string['footershowlogininfo'] = 'Sign-in information link';
$string['footershowlogininfo_desc'] = 'Show the Sign in or Sign out link in the footer.';
$string['footershowsupportlink'] = 'Contact site support link';
$string['footershowsupportlink_desc'] = 'Show the "Contact site support" link in the footer. Moodle shows it only to the users that the <strong>Support availability</strong> setting allows (Site administration > Server > Support contact).';
$string['servicesandsupporturl'] = 'Services and support link';
$string['servicesandsupporturl_desc'] = 'Address of the "Services and support" link in the footer. Only site administrators see this link. Leave empty to remove the link. The default is the contact page of the theme maintainer. This replaces Moodle\'s own <strong>Services and support link</strong> setting (Site administration > Server > Support contact).';
$string['footnote'] = 'Footnote';
$string['footnote_desc'] = 'Displayed at the bottom of every page. Example: copyright, privacy policy, terms of use, phone number. Example: &lt;li&gt;&lt;a href="https://example.com/page?id="4"&gt;Terms and Conditions&lt;/a&gt;&lt;/li&gt;&lt;li&gt;Copyright 2001.&lt;/li&gt;.';
$string['footertext'] = 'Page footer';
$string['footertextdesc'] = 'Add optional content into the footer section of your page.';

//
// Login tab.
//
$string['tablogin'] = 'Sign in';
$string['confirmlogout'] = 'Confirm sign out';
$string['confirmlogout_desc'] = 'Ask users to confirm before they sign out.';
$string['alternatelogouturl'] = 'Alternate sign-out URL';
$string['alternatelogouturl_desc'] = 'Only used for users who signed in with an account that is not a manual or email-based self-registration account.<br>Example: https://www.example.com/logout';

//
// About tab.
//
$string['abouttheme'] = 'About';

/**************************************
 * Visible to everyone.
 **************************************/
// Accessibility links
$string['skiptomain'] = 'Skip to main content';
$string['skiptoabout'] = 'Skip to "About"';
$string['skiptosectnav'] = 'Skip to section menu';
// Language toggle.
$string['languageselection'] = 'Language selection';
// ALT text for Government of Canada logo.
$string['governmentofcanada'] = 'Government of Canada / <span lang="fr">Gouvernement du Canada</span>';
// Search form.
$string['searchandmenus'] = 'Menu and search';
$string['searchwebsite'] = 'Search website';
$string['searchplaceholder'] = 'Search courses';
$string['search'] = 'Search';
// Custom menu.
$string['mainmenu'] = 'Main navigation menu';
$string['topicsmenu'] = 'Topics menu';
$string['youarehere'] = 'You are here:';
$string['menu'] = 'Menu';
// TODO: Identify.
$string['esckey'] = 'escape key';
$string['close'] = 'Close';
// User menu.
$string['accountmenu'] = 'Account menu';
// Account buttons.
$string['register'] = 'Register';
$string['signoninfo'] = 'Sign-in information';
$string['signedinas'] = 'Signed in as';
$string['accountsettings'] = 'Account settings';
$string['signon'] = 'Sign in';
$string['signout'] = 'Sign out';
// Report a problem on the page.
$string['reportaproblem'] = "Report a problem on this page";
$string['selectallthatapply'] = "Please select all that apply:";
$string['somethingisbroken'] = "Something is broken";
$string['providemoredetail'] = "Provide more details (optional):";
$string['spellinggrammarmistakes'] = "The page has spelling or grammar mistakes";
$string['informationwrong'] = "The information is wrong";
$string['informationoutdated'] = "The information is outdated";
$string['notwhatlookingfor'] = 'I can\'t find what I\'m looking for';
$string['describewhatlookingfor'] = 'Describe what you\'re looking for (optional):';
$string['other'] = "Other";
$string['submit'] = "Submit";
$string['thankyou'] = "Thank you for your help!";
$string['problemreport_course'] = 'Course:';
$string['problemreport_failed'] = 'Your report could not be sent. Please try again later.';
$string['problemreport_intro'] = 'A problem was reported with the "Report a problem on this page" form.';
$string['problemreport_noproblem'] = 'Select at least one problem.';
$string['problemreport_note'] = 'Your name is sent with your report. You will not receive a reply. Don\'t include any personal information.';
$string['problemreport_page'] = 'Page:';
$string['problemreport_problems'] = 'Problems:';
$string['problemreport_received'] = 'Your report has been sent.';
$string['problemreport_reportedby'] = 'Reported by:';
$string['problemreport_sent'] = 'Thank you for your help! Your report has been sent.';
$string['problemreport_small'] = '{$a->name} reported a problem on the page {$a->page}.';
$string['problemreport_subject'] = '{$a->site}: problem reported on the page {$a->page}';
$string['problemreport_toomany'] = 'You have sent too many reports in the last hour. Please try again later.';
// Footer.
$string['topofpage'] = 'Top of Page';
$string['datemodified'] = 'Date modified:';
$string['symbol'] = 'Symbol of the Government of Canada';
$string['footnoteheading'] = 'About this Web application';
// Buttons for course listings.
$string['courseinfo'] = 'Learn more <span class="sr-only">about course:</span>';
$string['courseenter'] = 'Enter<span class="sr-only"> the course:</span>';
$string['coursecontinue'] = 'Resume<span class="sr-only"> the course:</span>';
$string['coursereview'] = 'Review<span class="sr-only"> the completed course:</span>';
// 404 Error: Page not found.
$string['pagenotfound'] = 'Page not found';
$string['pagenotfoundmessage'] = 'We\'re sorry you ended up here. Sometimes a page gets moved or deleted, but hopefully we can help you find what you\'re looking for. Check that the web address (URL) is spelled correctly.';
$string['pagenotfoundreturn'] = 'Return to {$a}';
// Maintenance page.
$string['maintenancetitle'] = 'Systems maintenance';

$string['styleguide'] = 'Style guide';

$string['styleguidehtml'] = '
<div class="alert alert-warning">
   <p>This page is still in development. Content is not rendered accurately.</p>
</div>
<section>
    <h2>Heading 2 (<code>h2</code>)</h2>
    <section>
        <h3>Heading 3 (<code>h3</code>)</h3>
        <section>
            <h4>Heading 4 (<code>h4</code>)</h4>
            <section>
                <h5>Heading 5 (<code>h5</code>)</h5>
                <section>
                    <h6>Heading 6 (<code>h6</code>)</h6>
                    <p>Paragraph - default appearance</p>
                </section>
            </section>
        </section>
    </section>
</section>
<p><a href="#">Link</a></p>
<ul>
    <li>
        unordered list (<code>ul</code>) - level 1
        <ul>
            <li>
                unordered list (<code>ul</code>) - level 2
                <ul>
                    <li>unordered list (<code>ul</code>) - level 3</li>
                </ul>
            </li>
        </ul>
    </li>
</ul>
<ol>
    <li>ordered list (<code>ol</code>) - level 1</li>
    <li>
        ordered list (<code>ol</code>) - level 1
        <ol>
            <li>ordered list (<code>ol</code>) - level 2</li>
            <li>
                ordered list (<code>ol</code>) - level 2
                <ol>
                    <li>ordered list (<code>ol</code>) - level 3</li>
                    <li>ordered list (<code>ol</code>) - level 3</li>
                </ol>
            </li>
        </ol>
    </li>
</ol>
<table class="table table-striped">
    <caption>Table caption</caption>
    <thead>
        <tr>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
            <th scope="col">Table header (<code>th</code>)</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
        <tr>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
            <td>Table data (<code>td</code>)</td>
        </tr>
    </tbody>
</table>
<form method="post" action="#" class="form-horizontal">
    <div class="form-group">
        <label for="data1" class="col-sm-3 control-label">Form <code>input</code></label>
        <div class="col-sm-9">
            <input type="text" id="data1" name="data1" class="form-control">
        </div>
    </div>
    <div class="form-group">
        <label for="data2" class="col-sm-3 control-label">Form <code>textarea</code></label>
        <div class="col-sm-9">
            <textarea id="data2" rows="3" cols="15" name="data2" class="form-control"></textarea>
        </div>
    </div>
    <div class="form-group">
        <label for="data4" class="col-sm-3 control-label">Form <code>select</code></label>
        <div class="col-sm-9">
            <select name="data4" id="data4" class="form-control">
                <option value="1">Option 1</option>
                <option value="2">Option 2</option>
                <option value="3">Option 3</option>
                <option value="4">Option 4</option>
            </select>
        </div>
    </div>
    <div class="form-group">
        <div class="col-sm-offset-3 col-sm-9">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>
<blockquote>
    <p>"<code>blockquote</code>"</p>
    <footer><code>footer</code> <cite><code>cite</code></cite></footer>
</blockquote>
<h2 id="cnt-wdth-lmtd">Section with limited width content</h2>
<p>Add the CSS class name <code>.cnt-wdth-lmtd</code> to a sectioning element <code>&lt;section class="cnt-wdth-lmtd"&gt;...&lt;section&gt;</code> inside the main content of your page. More guidance are provided in the Content and IA specification.</p>
<section class="cnt-wdth-lmtd">
    <h3>Section example with limited width content</h3>
    <p>Different example text. Different example text. Different example text. Different example text. Different example text. Different example text. Different example text. Different example text.</p>
</section>
<h2 id="call-to-action">Call to action button</h2>
<p>Add the CSS class name <code>.btn-call-to-action</code> to a your button or link that define the main call for action for a page. For example the initiation button/link in a service initiation pages. More guidance are provided in the Content and IA specification.</p>
<div class="row">
    <div class="col-sm-6">
        <h3>Link</h3>
        <p class="mrgn-bttm-0"><a class="btn btn-call-to-action" href="#">[Call to action]</a></p>
        <pre><code>&lt;p&gt;&lt;a class="btn <strong>btn-call-to-action</strong>" href="#"&gt;[Call to action]&lt;/a&gt;&lt;/p&gt;</code></pre>
    </div>
    <div class="col-sm-6">
        <h3>Button</h3>
        <button class="btn btn-call-to-action" type="button">[Call to action]</button>
        <pre><code>&lt;button class="btn <strong>btn-call-to-action</strong>" type="button"&gt;[Call to action]&lt;/button&gt;</code></pre>
    </div>
</div>
';
