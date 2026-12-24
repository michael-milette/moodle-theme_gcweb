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

namespace theme_gcweb\output;

use coding_exception;
use html_writer;
use tabobject;
use tabtree;
use custom_menu_item;
use custom_menu;
use filter_manager;
use block_contents;
use navigation_node;
use action_link;
use stdClass;
use moodle_url;
use preferences_groups;
use action_menu;
use help_icon;
use single_button;
use single_select;
use paging_bar;
use url_select;
use context_course;
use pix_icon;
use theme_config;

/**
 * Renderers to align Moodle's HTML with that expected by Bootstrap.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. <www.tngconsulting.ca>
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @author     Ollie Savill
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class core_renderer extends \theme_boost\output\core_renderer {
    /** @var page_context|null The GCWeb template context for this page. */
    protected ?page_context $pagecontext = null;

    /** @var string[] Title identifiers of the links to leave out while the user menu is rendered. */
    protected array $hiddenusermenulinks = [];

    /** @var string|null Button content to use for the user menu while it is rendered. */
    protected ?string $usermenutrigger = null;

    /** @var array Name suffixes from user_name_suffix(), by user ID, so each user is read at most once. */
    protected array $usernamesuffixes = [];

    /** @var string|null Plain text of the page's H1, until a level 2 heading repeats it (see heading()). */
    protected ?string $pageh1 = null;

    /**
     * A heading, unless it is a level 2 heading that only repeats the page's H1.
     *
     * Core pages often print their own name as an H2 just after the page heading. GCWeb's H1 is already the
     * page name, so the first copy is left out to avoid two headings that say the same thing (WCAG 2.4.6).
     *
     * @param string $text The text of the heading.
     * @param int $level The level of importance of the heading. Defaulting to 2.
     * @param string|null $classes A space-separated list of CSS classes. Defaulting to null.
     * @param string|null $id An optional ID.
     * @return string the HTML to output.
     */
    public function heading($text, $level = 2, $classes = null, $id = null) {
        if ((int) $level === 2 && $this->pageh1 !== null && $this->plain_heading_text($text) === $this->pageh1) {
            $this->pageh1 = null;
            return '';
        }
        return parent::heading($text, $level, $classes, $id);
    }

    /**
     * Render a template, leaving out a title that only repeats the page's H1 (see heading()).
     *
     * The core_admin/settings template prints its "title" as an H2 on every admin settings page.
     *
     * @param string $templatename The template to render.
     * @param array|stdClass $context Context containing data for the template.
     * @return string
     */
    public function render_from_template($templatename, $context) {
        if ($templatename === 'core_admin/settings' && $this->pageh1 !== null) {
            $context = (array) $context;
            if (!empty($context['title']) && $this->plain_heading_text($context['title']) === $this->pageh1) {
                $context['title'] = null;
                $this->pageh1 = null;
            }
        }
        return parent::render_from_template($templatename, $context);
    }

    /**
     * Heading text without markup or extra spaces, for comparing headings.
     *
     * @param string $text Heading HTML.
     * @return string
     */
    protected function plain_heading_text(string $text): string {
        $text = html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return \core_text::strtolower(trim(preg_replace('/\s+/u', ' ', $text)));
    }

    /**
     * Returns '' which removes the default Moodle behaviour. We will deal with the language menu in a different way.
     * @return string empty string
     */
    public function lang_menu() {
        return '';
    }

    /**
     * Returns language menu or '', this method also checks forcing of languages in courses.
     * This function calls {@see core_renderer::render_single_select()} to actually display the language menu.
     * @return string The lang menu HTML or empty string
     */
    public function wet_lang_menu() {
        global $CFG;

        if (empty($CFG->langmenu)) {
            return '';
        }

        if ($this->page->course->id != SITEID && !empty($this->page->course->lang)) {
            // Do not show lang menu if language forced.
            return '';
        }

        $currlang = current_language();
        $langs = get_string_manager()->get_list_of_translations();

        if (count($langs) < 2) {
            return ''; // Do not display language menu if only one language.
        }
        $s = '';
        foreach ($langs as $lang => $language) {
            if ($lang != $currlang) {
                $url = new moodle_url($this->page->url, ['lang' => $lang ]);
                // Small screens show the language code (for example "FR") like GCWeb, larger screens the full name.
                $code = strtok($lang, '_');
                $link = html_writer::span($language, 'hidden-xs')
                    . html_writer::tag('abbr', $code, ['title' => $language, 'class' => 'visible-xs text-uppercase']);
                $s .= html_writer::tag('li', html_writer::link($url, $link, ['lang' => str_replace('_', '-', $lang)])) . PHP_EOL;
            }
        }

        return $s;
    }

    /**
     * The GCWeb template context for this page, built once and shared by the layout and header.
     *
     * @return page_context
     */
    public function page_context(): page_context {
        if ($this->pagecontext === null) {
            $this->pagecontext = new page_context($this->page, $this);
        }
        return $this->pagecontext;
    }

    /**
     * User menu, without the Profile and Log out links when the theme settings turn them off.
     *
     * The menu button shows the user's picture and first name, like Boost, instead of the full name.
     *
     * @param \stdClass|null $user A user object, usually $USER.
     * @param bool|null $withlinks true if a dropdown should be built.
     * @return string HTML fragment.
     */
    public function user_menu($user = null, $withlinks = null) {
        global $USER;

        $this->usermenutrigger = null;
        if (isloggedin() && !isguestuser() && ($user === null || $user->id == $USER->id) && !during_initial_install()) {
            $this->usermenutrigger = $this->user_menu_trigger();
        }

        $config = get_config('theme_gcweb');
        $this->hiddenusermenulinks = [];
        if (empty($config->showumprofilelink)) {
            $this->hiddenusermenulinks[] = 'profile,moodle';
        }
        if (empty($config->showumlogoutlink)) {
            $this->hiddenusermenulinks[] = 'logout,moodle';
        }

        try {
            return parent::user_menu($user, $withlinks);
        } finally {
            $this->hiddenusermenulinks = [];
            $this->usermenutrigger = null;
        }
    }

    /**
     * User menu button content, the same as in Boost: status notes, the user's picture, and the first name on wide screens.
     *
     * @return string HTML
     */
    protected function user_menu_trigger(): string {
        $data = (new \core\navigation\output\primary($this->page))->get_user_menu($this);
        $html = $this->render_from_template('core/user_menu_metadata', $data);
        if (!empty($data['userfirstname'])) {
            // Hidden from screen readers, as in Boost: the button is announced as "User menu".
            $html .= html_writer::span(
                s($data['userfirstname']),
                'userfirstname d-none d-xl-block',
                ['dir' => 'auto', 'aria-hidden' => 'true']
            );
        }
        return html_writer::span($html, 'userbutton');
    }

    /**
     * Renders an action menu. For the user menu, uses the GCWeb button and leaves out the links it should hide.
     *
     * @param action_menu $menu
     * @return string HTML
     */
    public function render_action_menu(action_menu $menu) {
        if (empty($this->hiddenusermenulinks) && $this->usermenutrigger === null) {
            return parent::render_action_menu($menu);
        }
        $hidden = $this->hiddenusermenulinks;
        $trigger = $this->usermenutrigger;
        // Only change the user menu itself, not menus rendered inside it.
        $this->hiddenusermenulinks = [];
        $this->usermenutrigger = null;

        if ($trigger !== null) {
            $menu->set_menu_trigger($trigger, 'nav-link');
        }
        if (empty($hidden)) {
            return parent::render_action_menu($menu);
        }

        // Same as core: we don't want the class icon there.
        $actions = $menu->get_secondary_actions();
        foreach ($actions as $action) {
            if ($action instanceof \core\output\action_menu\link && $action->has_class('icon')) {
                $action->attributes['class'] = preg_replace('/(^|\s+)icon(\s+|$)/i', '', $action->attributes['class']);
            }
        }
        if ($menu->is_empty()) {
            return '';
        }

        // Exported items keep the keys of the secondary actions they came from.
        $context = $menu->export_for_template($this);
        $items = [];
        foreach ($actions as $key => $action) {
            $isdivider = $action instanceof \core\output\action_menu\filler;
            if (
                !$isdivider && $action instanceof \core\output\action_menu\link
                    && in_array($action->attributes['data-title'] ?? '', $hidden, true)
            ) {
                continue;
            }
            // Don't leave a divider at either end, or two in a row.
            if ($isdivider && (empty($items) || end($items)['isdivider'])) {
                continue;
            }
            $items[] = ['isdivider' => $isdivider, 'item' => $context->secondary->items[$key]];
        }
        if (!empty($items) && end($items)['isdivider']) {
            array_pop($items);
        }
        $context->secondary->items = array_column($items, 'item');

        return $this->render_from_template('core/action_menu', $context);
    }

    /**
     * Standard head HTML, with the formatted "Additional HTML" head content and the course list display settings.
     *
     * @return string
     */
    public function standard_head_html() {
        global $CFG;

        $additionalhtmlhead = $CFG->additionalhtmlhead;
        $CFG->additionalhtmlhead = format_text(
            $additionalhtmlhead,
            FORMAT_HTML,
            ['noclean' => true, 'context' => $this->page->context]
        );
        $output = parent::standard_head_html();
        $CFG->additionalhtmlhead = $additionalhtmlhead;

        $output .= course_list::css_variables(get_config('theme_gcweb'));

        // The layout's head template already sets the character set.
        return str_replace('<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />', '', $output);
    }

    /**
     * GCWeb page header: WET banner, application bar, main menu and breadcrumbs.
     *
     * @return string
     */
    public function full_header() {
        $context = $this->page_context()->header();
        $this->page->requires->js_call_amd('theme_gcweb/wet_menu_fix', 'init');
        if ($context['mainmenumore']) {
            $this->page->requires->js_call_amd('theme_gcweb/main_menu_more', 'init');
        }
        return $this->render_from_template('theme_gcweb/header', $context);
    }

    /**
     * The full breadcrumb trail ("You are here"), as in Moodle 3.x.
     *
     * Boost shortens the trail because it shows the same links in its secondary navigation.
     * GCWeb pages need the full trail in the WET breadcrumb bar. The {@see breadcrumbs} class
     * fills in steps that Moodle leaves out. The "Pre-breadcrumbs" setting adds the
     * administrator's own items before the trail.
     *
     * @return string
     */
    public function navbar(): string {
        $items = (new breadcrumbs($this->page))->get_items();
        $prebreadcrumbs = $this->prebreadcrumbs();
        if (!$items && $prebreadcrumbs === '') {
            return '';
        }
        return $this->render_from_template('core/navbar', [
            'prebreadcrumbs' => $prebreadcrumbs,
            'get_items' => $items,
        ]);
    }

    /**
     * The breadcrumb items from the "Pre-breadcrumbs" setting, for example a link to the
     * department's website.
     *
     * The setting holds list items (`<li>`) entered by an administrator, so HTML is allowed.
     * It is not cleaned because HTML Purifier would drop list items that are outside a list.
     *
     * @return string
     */
    protected function prebreadcrumbs(): string {
        $html = trim((string) get_config('theme_gcweb', 'prebreadcrumbs'));
        if ($html === '') {
            return '';
        }
        return format_text($html, FORMAT_HTML, ['noclean' => true, 'context' => \core\context\system::instance()]);
    }

    /**
     * The "Services and support" link, for site administrators only, as in core.
     *
     * The address comes from the theme's "Services and support link" setting instead of Moodle's.
     * An empty setting removes the link.
     *
     * @return string
     */
    public function services_support_link(): string {
        global $CFG;

        $url = trim((string) get_config('theme_gcweb', 'servicesandsupporturl'));
        if (
            $url === '' ||
            during_initial_install() ||
            (isset($CFG->showservicesandsupportcontent) && $CFG->showservicesandsupportcontent == false) ||
            !is_siteadmin()
        ) {
            return '';
        }

        $content = $this->pix_icon('t/life-ring', '', 'moodle', ['class' => 'fa fa-life-ring']) .
            get_string('moodleservicesandsupport') .
            $this->pix_icon('i/externallink', get_string('opensinnewwindow'), 'moodle', ['class' => 'ms-1']);
        return html_writer::link(new moodle_url($url), $content, ['target' => '_blank']);
    }

    /**
     * Better page titles.
     *
     * @return string An alternate page title depending on the page.
     */
    public function pagetitle() {
        $title = '';
        if ($this->page->pagetype == 'site-index') {
            // Front page.
            if (empty($hometitle = get_config('theme_gcweb', 'hometitle'))) {
                $title = get_string('home');
            } else {
                $title = $hometitle;
            }
        } else if ($this->page->pagelayout == 'coursecategory') {
            $id = optional_param('categoryid', 0, PARAM_INT);
            if ($id) {
                // Category specific.
                $title = \core_course_category::get($id, MUST_EXIST, true)->name;
                $title = get_string('coursecategory') . ' : ' . format_string($title, false);
            } else {
                // All courses / Categories.
                $title = get_string('fulllistofcourses');
            }
        } else {
            // All other pages.
            $title = $this->page->title;
        }
        if (!empty(get_config('theme_gcweb', 'titlesitename'))) {
            global $SITE;
            $title .= ' - ' . $SITE->fullname;
        }
        // The title element can't hold markup, so tags are removed.
        $title = format_string($title, true, ['context' => context_course::instance(SITEID), "escape" => false]);

        return $title;
    }

    /**
     * Remove the site name that Moodle adds to the end of page titles (since Moodle 4.2), so it isn't repeated in the H1.
     *
     * Mirrors moodle_page::set_title(). Titles set without the site name are returned unchanged.
     *
     * @param string $title The page title.
     * @return string
     */
    protected function title_without_site_name(string $title): string {
        global $CFG;

        $field = empty($CFG->sitenameintitle) ? 'shortname' : $CFG->sitenameintitle;
        $site = get_site();
        $sitename = empty(trim($site->{$field} ?? '')) ? 'Moodle' : format_string($site->{$field});
        $suffix = \moodle_page::TITLE_SEPARATOR . $sitename;
        if ($title !== $suffix && str_ends_with($title, $suffix)) {
            return substr($title, 0, -strlen($suffix));
        }
        return $title;
    }

    /**
     * The page's own name: the most specific part of its title, without the site or course name.
     *
     * Since Moodle 4.2, page titles list the most specific part first, joined by " | ". Older-style titles
     * start with "Site name: " or "Course name: " instead; that start is removed too.
     *
     * @param string $title The page title, without the site name at the end.
     * @return string
     */
    protected function page_name(string $title): string {
        $name = explode(\moodle_page::TITLE_SEPARATOR, $title)[0];
        $site = get_site();
        $prefixes = [$site->fullname, $site->shortname];
        if ($this->page->course->id != SITEID) {
            $prefixes[] = $this->page->course->fullname;
            $prefixes[] = $this->page->course->shortname;
        }
        foreach ($prefixes as $prefix) {
            foreach (array_unique([$prefix, format_string($prefix)]) as $text) {
                $text = trim((string) $text) . ': ';
                if ($text !== ': ' && str_starts_with($name, $text) && strlen($name) > strlen($text)) {
                    return substr($name, strlen($text));
                }
            }
        }
        return trim($name) === '' ? $title : $name;
    }

    /**
     * " (First Last)" for the user that a profile-related page is about.
     *
     * The logged-in user's own pages use the record Moodle has already loaded. Other users are read once per request,
     * and their name is only shown to someone who may see their profile, because the user ID comes from the URL.
     *
     * @param int $userid The user's ID.
     * @return string|null The suffix (HTML), an empty string if the viewer may not see the user, or null if there is no such user.
     */
    protected function user_name_suffix(int $userid): ?string {
        global $USER;

        if (empty($userid)) {
            return null;
        }
        if (!array_key_exists($userid, $this->usernamesuffixes)) {
            $user = ($userid == $USER->id) ? $USER : \core_user::get_user($userid);
            if (!$user || !empty($user->deleted)) {
                $suffix = null;
            } else {
                $course = $this->page->course->id != SITEID ? $this->page->course : null;
                $visible = $userid == $USER->id || \core\user::can_view_profile($user, $course);
                $suffix = $visible ? ' (' . s($user->firstname . ' ' . $user->lastname) . ')' : '';
            }
            $this->usernamesuffixes[$userid] = $suffix;
        }
        return $this->usernamesuffixes[$userid];
    }

    /**
     * Better page headings.
     *
     * By default the H1 is the page's own name (see page_name()). The cases below cover pages where that isn't
     * the best heading.
     *
     * @param string $title The page title.
     * @return string An alternate page heading (h1) depending on the page layout, type and mode.
     */
    public function pageheading($title) {
        global $USER;

        $title = $this->page_name($this->title_without_site_name((string) $title));
        $mode = optional_param('mode', '', PARAM_ALPHA);
        if (!isguestuser() && isloggedin()) {
            $profilefullname = ' (' . s($USER->firstname . ' ' . $USER->lastname) . ')';
            $defaultid = optional_param('user', optional_param('id', $USER->id, PARAM_INT), PARAM_INT);
            $userid = optional_param('userid', $defaultid, PARAM_INT);
        } else {
            $profilefullname = '';
            $userid = 0;
        }
        switch ($this->page->pagelayout) {
            case $this->page->pagetype == 'mod-forum-user': // Forum posts.
                $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                switch ($mode) {
                    case 'discussions':
                        $title = get_string('myprofileotherdis', 'mod_forum') . $profilefullname;
                        break;
                    default:
                        $title = get_string('forumposts', 'forum') . $profilefullname;
                        break;
                }
                break;
            case substr($this->page->pagetype, 0, 4) == 'mod-': // An activity: its name.
                if (!empty($this->page->cm->name)) {
                    $title = format_string($this->page->cm->name, false, ['context' => $this->page->context]);
                }
                break;
            case 'incourse':
                switch ($this->page->pagetype) {
                    case 'notes-index': // Notes.
                        $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                        $title = get_string('notes', 'notes') . $profilefullname;
                        break;
                    case 'backup-import': // Course > Import.
                        $title = get_string('importdata');
                        break;
                }
                break;
            case 'standard':
                $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                switch ($this->page->pagetype) {
                    case 'grade-report-overview-index': // Grades overview.
                        $title = get_string('gradesoverview', 'gradereport_overview') . $profilefullname;
                        break;
                    case 'badges-mybadges': // Badges.
                        $title .= $profilefullname;
                        break;
                    case 'badges-preferences': // Badges Preference.
                        $title .= $profilefullname;
                        break;
                    case 'badges-mybackpack': // My backpack Preference.
                        $title .= $profilefullname;
                        break;
                    case 'blog-external_blogs': // External blogs.
                        $title = get_string('externalblogs', 'blog') . $profilefullname;
                        break;
                    case 'blog-index': // Blogs Entries.
                        $title = get_string('myprofileuserblogs', 'blog') . $profilefullname;
                        break;
                    case 'admin-tool-lp-plans': // Learning plans.
                        $title = get_string('learningplans', 'tool_lp') . $profilefullname;
                        break;
                    case 'admin-tool-lp-user_evidence_list': // Evidence of prior learning.
                        $title = get_string('userevidence', 'tool_lp') . $profilefullname;
                        break;
                    case 'admin-tool-lp-user_evidence_edit': // Evidence of prior learning.
                        $title = get_string('addnewuserevidence', 'tool_lp') . $profilefullname;
                        break;
                    case 'calendar-view': // Calendar.
                        $title = get_string('calendar', 'calendar');
                }
                break;
            case 'course': // The course page: the course name.
                $course = $this->page->course;
                $coursecontext = context_course::instance($course->id);
                $title = format_string($course->fullname, false, ['context' => $coursecontext]);
                break;
            case 'coursecategory':
                $id = optional_param('categoryid', 0, PARAM_INT);
                if ($id) {
                    // Category specific.
                    $title = \core_course_category::get($id, MUST_EXIST, true)->name;
                    $title = format_string($title, false);
                } else {
                    // All courses.
                    $title = get_string('fulllistofcourses');
                }
                break;
            case 'frontpage': // Home page.
                if (empty($title = get_config('theme_gcweb', 'hometitle'))) {
                    $title = get_string('home');
                } else {
                    $title = format_string($title, false);
                }
                break;
            case 'login':
                switch ($this->page->pagetype) {
                    case 'login-index': // Sign-in / Login.
                        $title = get_string('signon', 'theme_gcweb');
                        break;
                    case 'login-logout': // Sign-out.
                        $title = get_string('signout', 'theme_gcweb');
                        break;
                    case 'login-signup': // Register.
                        // Not the page title: since Moodle 4.2 it ends with the site name.
                        $title = get_string('register', 'theme_gcweb') . ' : ' . get_string('newaccount');
                        break;
                }
                break;
            case 'base':
                switch ($this->page->pagetype) {
                    case 'login-logout': // Signout confirmation.
                        $title = get_string('signout', 'theme_gcweb');
                        break;
                }
                break;
            case 'mypublic':
                switch ($this->page->pagetype) {
                    case 'user-profile': // Account settings (Profile).
                        $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                        $title = get_string('publicprofile') . $profilefullname;
                        break;
                }
                break;
            case 'report':
                $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                switch ($this->page->pagetype) {
                    case 'report-log-user': // Log Report.
                        switch ($mode) {
                            case 'today':
                                $title = get_string('todaylogs') . $profilefullname;
                                break;
                            default:
                                $title = get_string('alllogs') . $profilefullname;
                        }
                        break;
                    case 'report-outline-user':
                        switch ($mode) {
                            case 'outline':
                                $title = get_string('outlinereport') . $profilefullname;
                                break;
                            case 'complete':
                                $title = get_string('completereport') . $profilefullname;
                                break;
                        }
                        break;
                    case 'course-user': // Activity Report (grade).
                        if ($mode == 'grade') {
                            $title = get_string('pluginname', 'gradereport_user') . ' - ' .
                                get_string('gradenoun') . $profilefullname;
                        }
                        break;
                }
                break;
            case 'admin':
                if ($this->page->pagetype == 'login-change_password') {
                    $userid = $USER->id;
                } else {
                    $profilefullname = $this->user_name_suffix($userid) ?? $profilefullname;
                }

                switch ($this->page->pagetype) {
                    case 'user-preferences': // Preferences.
                        $title = get_string('accountsettings', 'theme_gcweb') . $profilefullname;
                        break;
                    case 'user-editadvanced': // Edit Profile.
                    case 'user-edit': // Edit Profile.
                        $title = get_string('editmyprofile') . $profilefullname;
                        break;
                    case 'login-change_password': // Change password.
                        $title .= $profilefullname;
                        break;
                    case 'user-language': // Preferred language.
                        $title = get_string('preferredlanguage') . $profilefullname;
                        break;
                    case 'user-forum': // Forum Preferences.
                        $title = get_string('forumpreferences') . $profilefullname;
                        break;
                    case 'user-editor': // Editor Preferences.
                        $title = get_string('editorpreferences') . $profilefullname;
                        break;
                    case 'user-calendar': // Calendar Preferences.
                        $title = get_string('calendarpreferences', 'calendar') . $profilefullname;
                        break;
                    case 'message-edit': // Message Preferences.
                        $title .= $profilefullname;
                        break;
                    case 'message-notificationpreferences': // Notification Preferences.
                        $title .= $profilefullname;
                        break;
                    case 'blog-preferences': // Blog Preferences.
                        $title = get_string('preferences', 'blog') . $profilefullname;
                        break;
                    case 'blog-external_blog_edit': // Register an external blog.
                        $title = get_string('addnewexternalblog', 'blog') . $profilefullname;
                        break;
                    case 'report-usersessions-user': // Browser sessions.
                        $title .= $profilefullname;
                        break;
                    case 'auth-oauth2-linkedlogins': // Linked Logins.
                        $title = get_string('linkedlogins', 'auth_oauth2') . $profilefullname;
                        break;
                    case 'admin-setting-themesettinggcweb': // This Theme's settings.
                        $title = get_string('themesettingsname', 'admin', get_string('pluginname', 'theme_gcweb'));
                        break;
                    case 'admin-search': // Site administration.
                        $title = get_string('administrationsite');
                        break;
                    case 'admin-user-editadvanced': // Add a new user.
                        $title = get_string('addnewuser');
                        break;
                    case 'backup-restorefile': // Restore a course.
                        $title = get_string('restorecourse', 'backup');
                        break;
                    case 'backup-backup': // Course backup. Its title is only the course name.
                        $title = get_string('backup');
                        break;
                    case 'course-completion': // Course completion settings. Its title is only the course name.
                        $title = get_string('coursecompletion', 'completion');
                        break;
                    case 'course-bulkcompletion': // Course completion.
                        $title = get_string('coursecompletion', 'completion') . " ($title)";
                        break;
                }
                break;
        }

        $this->pageh1 = $this->plain_heading_text($title);
        return $title;
    }

    /**
     * Renders the login form.
     *
     * @param \core_auth\output\login $form The renderable.
     * @return string
     */
    public function render_login(\core_auth\output\login $form) {
        global $SESSION;

        $context = $form->export_for_template($this);

        // Moodle 4.x+ no longer exports this flag. Show the "Is this your first time here?" box when there are
        // instructions to show. Leave it out when the only text is Moodle's "Don't have an account?", which
        // the sign-up link under the login form already shows.
        $context->hasinstructions = !empty($context->hasauthinstructions)
            || (!empty($context->instructions) && empty($context->cansignup));

        // Adding ?local=1 to the login page URL shows the login form even when Moodle's "Display manual login
        // form" setting hides it, so administrators can still log in with a manual account. It is remembered in
        // the session because a failed login reloads the page without it. ?local=0 forgets it. This adds no
        // access: the login page accepts a username and password even when the form is hidden.
        $local = optional_param('local', null, PARAM_BOOL);
        if ($local !== null) {
            $SESSION->theme_gcweb_locallogin = (bool) $local;
        }
        if (!empty($SESSION->theme_gcweb_locallogin)) {
            $context->showloginform = true;
        }

        return $this->render_from_template('theme_gcweb/loginform', $context);
    }

    /**
     * Returns the main content placeholder for layouts that already have a <main> element.
     *
     * Core's main_content() wraps the content in role="main", which would put a second main landmark
     * inside the layout's <main> element. Layouts without a <main> element still use main_content().
     *
     * @return string
     */
    public function main_content_in_landmark(): string {
        return '<div data-region="gcweb-main-content">' . $this->unique_main_content_token . '</div>';
    }

    // phpcs:disable Generic.CodeAnalysis.UselessOverridingMethod.Found
    /**
     * Starts streaming content into an element, as core does, but into the GCWeb main content area by default.
     *
     * @param string $selector Where new content should be appended.
     * @param string $element Which element contains the streamed content.
     * @return string|null HTML to be written.
     */
    public function select_element_for_append(
        string $selector = '#region-main [data-region="gcweb-main-content"]',
        string $element = 'div'
    ) {
        return parent::select_element_for_append($selector, $element);
    }
    // phpcs:enable Generic.CodeAnalysis.UselessOverridingMethod.Found

    /**
     * Renders the custom menu, ensuring it is always shown even if no menu items are configured globally.
     *
     * @param string $custommenuitems Optional custom menu items.
     * @return string Rendered menu HTML.
     */
    public function custom_menu($custommenuitems = '') {
        global $CFG;

        if (empty($custommenuitems) && !empty($CFG->custommenuitems)) {
            $custommenuitems = $CFG->custommenuitems;
        }
        // Don't filter menus on Theme Settings page or it will filter the custommenuitems field in the page and loose the tags.
        // Don't apply auto-linking filters.
        $filtermanager = filter_manager::instance();
        $filteroptions = ['originalformat' => FORMAT_HTML, 'noclean' => true];
        $skipfilters = ['activitynames', 'data', 'glossary', 'sectionnames', 'bookchapters', 'urltolink'];

        // Filter Custom Menu.
        $custommenuitems = $filtermanager->filter_text($custommenuitems, $this->page->context, $filteroptions, $skipfilters);
        $custommenu = new custom_menu($custommenuitems, current_language());
        return $this->render_custom_menu($custommenu);
    }

    /**
     * Renders the custom menu items for the WET menu, with dividers marked on the next item.
     *
     * The language menu is not added here: the theme shows its own language link in the header.
     *
     * @param custom_menu $menu
     * @return string HTML list items.
     */
    protected function render_custom_menu(custom_menu $menu) {
        $items = array_map(fn(custom_menu_item $item) => $item->export_for_template($this), $menu->get_children());
        $content = '';
        foreach (navigation::mark_dividers($items) as $context) {
            $content .= $this->render_from_template('core/custom_menu_item', $context);
        }
        return $content;
    }

    /**
     * Returns HTML to display at the top of the body, filtering additional HTML through Moodle filters.
     *
     * @return string HTML content.
     */
    public function standard_top_of_body_html() {
        global $CFG;
        $additionalhtmltopofbody = $CFG->additionalhtmltopofbody;
        $CFG->additionalhtmltopofbody = format_text(
            $CFG->additionalhtmltopofbody,
            FORMAT_HTML,
            ['noclean' => true, 'context' => $this->page->context]
        );
        $output = parent::standard_top_of_body_html();
        $CFG->additionalhtmltopofbody = $additionalhtmltopofbody;
        return $output;
    }

    /**
     * Returns HTML to display at the end of the body, filtering additional HTML through Moodle filters.
     *
     * @return string HTML content.
     */
    public function standard_end_of_body_html() {
        global $CFG;
        $additionalhtmlfooter = $CFG->additionalhtmlfooter;
        $CFG->additionalhtmlfooter = format_text(
            $CFG->additionalhtmlfooter,
            FORMAT_HTML,
            ['noclean' => true, 'context' => $this->page->context]
        );
        $output = parent::standard_end_of_body_html();
        $CFG->additionalhtmlfooter = $additionalhtmlfooter;
        return $output;
    }
}
