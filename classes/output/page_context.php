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

use core\context\course as context_course;
use core\context\system as context_system;
use core\output\html_writer;
use core\url as moodle_url;
use moodle_page;
use stdClass;
use theme_gcweb\local\problem_report;

/**
 * Builds the template context shared by the GCWeb layouts and header.
 *
 * Values are built once per page.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page_context {
    /** @var string User preference that stores whether the block drawer is open. Registered by theme_boost. */
    public const BLOCKDRAWER_PREFERENCE = 'drawer-open-block';

    /** @var stdClass The theme_gcweb plugin configuration. */
    protected stdClass $config;

    /** @var navigation Moodle 5.3 navigation for this page. */
    protected navigation $navigation;

    /** @var array|null Header context, built on first use. */
    protected ?array $header = null;

    /** @var array|null Layout context, built on first use. */
    protected ?array $layout = null;

    /**
     * Constructor.
     *
     * @param moodle_page $page The page being rendered.
     * @param core_renderer $output The GCWeb core renderer for the page.
     */
    public function __construct(
        /** @var moodle_page The page being rendered. */
        protected moodle_page $page,
        /** @var core_renderer The GCWeb core renderer for the page. */
        protected core_renderer $output,
    ) {
        $this->config = get_config('theme_gcweb');
        $this->navigation = new navigation($page, $output, $this->config);
    }

    /**
     * The navigation helper for this page.
     *
     * @return navigation
     */
    public function navigation(): navigation {
        return $this->navigation;
    }

    /**
     * Context for the GCWeb header template (theme_gcweb/header).
     *
     * @return array
     */
    public function header(): array {
        global $CFG, $SITE, $USER;

        if ($this->header !== null) {
            return $this->header;
        }

        $shownavbar = empty($this->page->layout_options['nonavbar']);
        $primarynav = $shownavbar ? $this->navigation->primary_items() : [];
        $custommenu = $shownavbar ? trim($this->output->custom_menu()) : '';
        $hasnavbar = $shownavbar && (!empty($primarynav) || $custommenu !== '');
        $colouroverride = \theme_gcweb\local\url_mode::get_colour_override();
        $colouroff = $colouroverride === \theme_gcweb\local\url_mode::COLOUR_OFF;
        $activesubtheme = \theme_gcweb\local\url_mode::get_active_subtheme($this->config);
        $this->header = [
            'output' => $this->output,
            'wwwroot' => $CFG->wwwroot,
            'wetboew' => $this->wetboew_url(),
            'lang' => $this->lang(),
            'langmenu' => $this->lang_menu(),
            'alternatelogo' => $this->alternate_logo(),
            'siglogo' => $this->output->image_url(
                $this->lang() === 'fr' ? 'sig-blk-fr' : 'sig-blk-en',
                'theme_gcweb'
            )->out(false),
            'siglogodark' => $this->output->image_url(
                $this->lang() === 'fr' ? 'sig-dark-fr' : 'sig-dark-en',
                'theme_gcweb'
            )->out(false),
            'sitename' => format_string(
                $SITE->fullname,
                true,
                ['context' => context_system::instance(), 'escape' => false]
            ),
            'showsearch' => $this->show_search(),
            'searchurl' => (new moodle_url('/course/search.php'))->out(false),
            'breadcrumbs' => $this->breadcrumbs(),
            'userid' => $USER->id,
            'hasnavbar' => $hasnavbar,
            'accountbuttonsbelow' => $hasnavbar && $activesubtheme === \theme_gcweb\local\colour_scheme::GCDS,
            'navbar' => $this->output->navbar(),
            'pageheadingbutton' => $this->output->page_heading_button(),
            'courseheader' => $this->output->course_header(),
            'primarynav' => $primarynav,
            'custommenu' => $custommenu,
            'mainmenumore' => $hasnavbar && $this->main_menu_more(),
            'skiptocourseindex' => $this->navigation->course_index_open(),
            'colourmodemenu' => $colouroff ? '' : \theme_boost\colour_mode::render_menu($this->output),
            'colourmodetitle' => (!$colouroff && \theme_boost\colour_mode::is_enabled())
                ? get_string(
                    'colourmodeselected',
                    'theme_boost',
                    get_string('colourmode:' . \theme_boost\colour_mode::get_current_mode(), 'theme_boost')
                )
                : '',
        ] + $this->account_links();

        return $this->header;
    }

    /**
     * Context for the columns layout template (theme_gcweb/columns).
     *
     * @return array
     */
    public function layout(): array {
        global $CFG;

        if ($this->layout !== null) {
            return $this->layout;
        }

        // Keep this order: the head HTML must be built before the blocks add their JavaScript.
        $standardheadhtml = $this->output->standard_head_html();
        $courseindex = $this->navigation->course_index();
        $courseindexopen = $this->navigation->course_index_open();
        $blocks = $this->blocks();
        if ($courseindex !== '' || $blocks['hasblocks']) {
            $this->page->requires->js_call_amd('theme_gcweb/drawer_toggles', 'init');
        }
        $regionmainsettingsmenu = $this->region_main_settings_menu();
        $context = context_system::instance();

        $this->layout = [
            'output' => $this->output,
            'wwwroot' => $CFG->wwwroot,
            'wetboew' => $this->wetboew_url(),
            'lang' => $this->lang(),
            'langmenu' => $this->lang_menu(),
            'loggedin' => isloggedin() && !isguestuser(),
            'standard_head_html' => $standardheadhtml,
            'htmlattributes' => $this->html_attributes(),
            'bodyattributes' => $this->body_attributes($courseindex !== ''),
            'pageheading' => $this->output->pageheading($this->page->title),
            'pageheadinghidden' => $this->page_heading_hidden(),
            'pagebutton' => str_replace('singlebutton', 'btn btn-default', (string) $this->output->page_heading_button()),
            'headeractions' => $this->page->get_header_actions(),
            'alerts' => $this->alerts(),
            'lastmodified' => $this->last_modified(),
            'regionmainsettingsmenu' => $regionmainsettingsmenu,
            'hasregionmainsettingsmenu' => !empty($regionmainsettingsmenu),
            'secondarymoremenu' => $this->navigation->secondary(),
            'overflow' => $this->navigation->overflow(),
            'headercontent' => $this->activity_header(),
            'courseindex' => $courseindex,
            'courseindexopen' => $courseindexopen,
        ] + $this->course_index_heading() + [
            'problemreport' => $this->problem_report(),
            'showsharebutton' => !empty($this->config->showshare),
            'showmoodledocs' => !empty($this->config->footershowmoodledocs),
            'homelink' => $this->home_link(),
            'showsupportlink' => !empty($this->config->footershowsupportlink),
            'showmoodlebranding' => !empty($this->config->footershowmoodlelogo),
            'showlogininfo' => !empty($this->config->footershowlogininfo),
            'footnote' => format_text($this->config->footnote ?? '', FORMAT_HTML, ['noclean' => true, 'context' => $context]),
            'footertext' => format_text($this->config->footertext ?? '', FORMAT_HTML, ['noclean' => true, 'context' => $context]),
            'wmmslogo' => $this->output->image_url('wmms-blk', 'theme_gcweb')->out(false),
            'wmmslogodark' => $this->output->image_url('wmms-dark', 'theme_gcweb')->out(false),
        ] + $blocks;

        return $this->layout;
    }

    /**
     * Whether the page shows blocks beside the main content.
     *
     * @return bool
     */
    public function has_blocks(): bool {
        if ($this->layout !== null) {
            return !empty($this->layout['hasblocks']);
        }
        return !empty($this->blocks()['hasblocks']);
    }

    /**
     * URL of the vendored WET-BOEW framework folder.
     *
     * @return string
     */
    protected function wetboew_url(): string {
        return (new moodle_url('/theme/' . $this->page->theme->name . '/framework'))->out(false);
    }

    /**
     * Two-letter language code. WET-BOEW expects "en" or "fr", not "fr_ca".
     *
     * @return string
     */
    protected function lang(): string {
        return strtolower(substr(current_language(), 0, 2));
    }

    /**
     * The alternate logo for the page language, or null to show the Government of Canada signature.
     *
     * French pages use the French logo if there is one, then the English logo. Other pages use the English logo.
     * The width and height are saved when the logo is uploaded. They are 0 if unknown.
     *
     * @return array|null URL, width and height, the width shown at the maximum header height (displaywidth),
     *     and the name for screen readers (name, HTML).
     */
    protected function alternate_logo(): ?array {
        // Matches the maximum logo height in scss/gcweb/_header-brand.scss.
        $maxheight = 40;

        $settings = $this->lang() === 'fr' ? ['alternatelogofr', 'alternatelogoen'] : ['alternatelogoen'];
        foreach ($settings as $setting) {
            $url = $this->page->theme->setting_file_url($setting, $setting);
            if (!$url) {
                continue;
            }
            $width = (int) ($this->config->{$setting . 'width'} ?? 0);
            $height = (int) ($this->config->{$setting . 'height'} ?? 0);
            if ($width <= 0 || $height <= 0) {
                $width = $height = 0;
            }
            return [
                'url' => $url,
                'width' => $width,
                'height' => $height,
                'displaywidth' => $height > $maxheight ? (int) ceil($width * $maxheight / $height) : $width,
                'name' => $this->alternate_logo_name(),
            ];
        }
        return null;
    }

    /**
     * The name in the alternate logo, for screen readers, like the Government of Canada signature.
     *
     * The logo is bilingual, so the name is given in the page language first, then in the other official
     * language. Each part not in the page language is marked with its language, so screen readers
     * pronounce it correctly. Without a name, the site name is used.
     *
     * @return string HTML.
     */
    protected function alternate_logo_name(): string {
        global $SITE;

        $pagelang = $this->lang();
        $langs = $pagelang === 'fr' ? ['fr', 'en'] : ['en', 'fr'];
        $parts = [];
        foreach ($langs as $lang) {
            $name = trim($this->config->{'alternatelogoname' . $lang} ?? '');
            if ($name === '') {
                continue;
            }
            $name = format_string($name, true, ['context' => context_system::instance()]);
            $parts[] = $lang === $pagelang ? $name : html_writer::span($name, '', ['lang' => $lang]);
        }
        if (!$parts) {
            return format_string($SITE->fullname, true, ['context' => context_system::instance()]);
        }
        return implode(' / ', $parts);
    }

    /**
     * WET language toggle links, or an empty string when the toggle is not available.
     *
     * @return string
     */
    protected function lang_menu(): string {
        global $CFG;

        // Language switching is not available after a form POST.
        $ispost = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
        if (
            empty($CFG->langmenu) || $ispost
                || (isset($this->page->layout_options['langmenu']) && !$this->page->layout_options['langmenu'])
        ) {
            return '';
        }
        return $this->output->wet_lang_menu();
    }

    /**
     * Whether to show the WET search box.
     *
     * @return bool
     */
    protected function show_search(): bool {
        global $CFG;
        return !empty($this->config->showsearch) && empty($this->page->layout_options['nosearch'])
            && (!empty($CFG->enableglobalsearch) || has_capability('moodle/search:query', context_system::instance()));
    }

    /**
     * Whether main menu items that do not fit on one line move into a "More" menu.
     *
     * On by default, including on upgraded sites where the setting was never saved.
     *
     * @return bool
     */
    protected function main_menu_more(): bool {
        return (bool) ($this->config->mainmenumore ?? true);
    }

    /**
     * Breadcrumb HTML, or an empty string on the home page unless the theme shows them there.
     *
     * @return string
     */
    protected function breadcrumbs(): string {
        if ($this->page->pagetype == 'site-index' && empty($this->config->showhomebreadcrumbs)) {
            return '';
        }
        return $this->output->navbar();
    }

    /**
     * Sign-on, sign-out, register and account settings links for the header.
     *
     * @return array
     */
    protected function account_links(): array {
        global $CFG, $USER;

        $links = [
            'loggedin' => isloggedin() && !isguestuser(),
            'showaccountsettings' => false,
            'accountsettingsurl' => '',
            'signouturl' => '',
            'showregister' => false,
            'registerurl' => '',
            'signonurl' => '',
        ];

        if ($links['loggedin']) {
            if ($this->page->pagetype != 'login-logout') {
                // Filtered so the URL can use filter tags, such as a session key or a URL for each language.
                $alternatelogouturl = format_string(
                    $this->config->alternatelogouturl ?? '',
                    true,
                    ['context' => context_system::instance(), 'escape' => false]
                );
                if ($USER->auth == 'oauth2' && !empty($alternatelogouturl)) {
                    $links['signouturl'] = (new moodle_url($alternatelogouturl))->out(false);
                } else {
                    $params = empty($this->config->confirmlogout) ? ['sesskey' => sesskey()] : [];
                    $links['signouturl'] = (new moodle_url('/login/logout.php', $params))->out(false);
                }
            }
            $links['showaccountsettings'] = !empty($this->config->showaccountsettings);
            if (has_capability('moodle/user:editownprofile', context_system::instance())) {
                $links['accountsettingsurl'] = (new moodle_url('/user/profile.php'))->out(false);
            }
            return $links;
        }

        require_once($CFG->libdir . '/authlib.php');
        $alternateregisterurl = $this->config->alternateregisterurl ?? '';
        // Only offer Register when an account can actually be created: through Moodle's
        // self-registration or through a separate sign-up page set in alternateregisterurl.
        $links['showregister'] = !empty($this->config->showregister)
            && (!empty($alternateregisterurl) || signup_is_enabled())
            && $this->page->pagetype != 'login-signup';
        if ($links['showregister']) {
            $url = empty($alternateregisterurl) ? '/login/signup.php' : $alternateregisterurl;
            $links['registerurl'] = (new moodle_url($url))->out(false);
        }
        if (!empty($this->config->showsignon) && $this->page->pagetype != 'login-index') {
            $url = empty($CFG->alternateloginurl) ? '/login/index.php' : $CFG->alternateloginurl;
            $links['signonurl'] = (new moodle_url($url))->out(false);
        }
        return $links;
    }

    /**
     * HTML tag attributes, with a two-letter lang code and no xml:lang, for WET-BOEW.
     *
     * @return string
     */
    protected function html_attributes(): string {
        $attributes = $this->output->htmlattributes();
        $attributes = preg_replace('/\s*xml:lang="[^"]*"/', '', $attributes);
        return preg_replace_callback('/\blang="([^"]*)"/', fn($match) => 'lang="' . substr($match[1], 0, 2) . '"', $attributes);
    }

    /**
     * BODY tag attributes.
     *
     * @param bool $hascourseindex Whether the page has a course index.
     * @return string
     */
    protected function body_attributes(bool $hascourseindex): string {
        $classes = [];
        if (!empty($this->config->sitetype)) {
            $classes[] = $this->config->sitetype;
        }
        if ($hascourseindex) {
            $classes[] = 'gcweb-has-courseindex';
        }
        return $this->output->body_attributes($classes);
    }

    /**
     * Extra attributes for the H1 heading. Hides the heading on the home page if the theme says so.
     *
     * @return string
     */
    protected function page_heading_hidden(): string {
        if ($this->page->pagetype == 'site-index' && empty($this->config->showhometitle)) {
            return ' property="name" class="wb-inv"';
        }
        return '';
    }

    /**
     * Course name and link for the course index drawer heading, like Boost's drawers layout.
     *
     * @return array
     */
    protected function course_index_heading(): array {
        $course = $this->page->course;
        if (empty($course->id)) {
            return ['coursefullname' => '', 'courseurl' => null];
        }
        return [
            'coursefullname' => format_string(
                $course->fullname,
                true,
                ['context' => context_course::instance($course->id), 'escape' => false]
            ),
            'courseurl' => (new moodle_url('/course/view.php', ['id' => $course->id]))->out(false),
        ];
    }

    /**
     * Site-wide alerts set in the theme settings.
     *
     * @return string
     */
    protected function alerts(): string {
        $alerts = '';
        for ($cnt = 1; $cnt <= 4; $cnt++) {
            if (empty($this->config->{"alert{$cnt}enable"})) {
                continue;
            }
            // Skip alerts the user has closed.
            if (($_COOKIE['gcwebalert-' . $cnt] ?? '') === 'closed') {
                continue;
            }
            $alerts .= '<section class="alert alert-' . s($this->config->{"alert{$cnt}type"} ?? 'info') . '">';
            if (!empty($this->config->{"alert{$cnt}title"})) {
                $alerts .= '<h2>' . $this->config->{"alert{$cnt}title"} . '</h2>';
            }
            $alerts .= '<p>' . ($this->config->{"alert{$cnt}text"} ?? '') . '</p>';
            $alerts .= '</section>';
        }
        if ($alerts === '') {
            return '';
        }
        $alerts = format_text($alerts, FORMAT_HTML, ['noclean' => true, 'context' => context_system::instance()]);
        return '<div class="gcwebalerts">' . $alerts . '</div>';
    }

    /**
     * Date shown in the WET "Date modified" footer line (YYYY-MM-DD).
     *
     * Course pages use the course start date. Site pages use the page's last edit.
     * Other pages use the Moodle release date.
     *
     * @return string
     */
    protected function last_modified(): string {
        global $CFG;

        $course = $this->page->course;
        if (!empty($course->startdate)) {
            return date('Y-m-d', $course->startdate);
        }
        $cm = $this->page->cm;
        if ($cm) {
            if ($cm->modname == 'page') {
                // The page's view.php has already loaded the page record.
                $timemodified = $this->page->activityrecord->timemodified ?? 0;
                if ($timemodified) {
                    return date('Y-m-d', $timemodified);
                }
            } else if (!empty($course->timemodified)) {
                return date('Y-m-d', $course->timemodified);
            }
        }
        $version = (string) intval($CFG->version);
        return substr($version, 0, 4) . '-' . substr($version, 4, 2) . '-' . substr($version, 6, 2);
    }

    /**
     * Settings menu shown in the main region. Not shown when the secondary navigation already has the settings.
     *
     * @return string
     */
    protected function region_main_settings_menu(): string {
        if ($this->page->include_region_main_settings_in_header_actions() || $this->page->has_secondary_navigation()) {
            return '';
        }
        return (string) $this->output->region_main_settings_menu();
    }

    /**
     * Activity header (title, completion, description) for activity pages.
     *
     * @return array|false
     */
    protected function activity_header(): array|false {
        if (!empty($this->page->layout_options['noactivityheader'])) {
            return false;
        }
        return $this->page->activityheader->export_for_template($this->output) ?: false;
    }

    /**
     * "Report a problem on this page" button.
     *
     * The button links to the Report a problem URL setting if there is one. Otherwise, signed-in people
     * get the built-in form, and everyone else gets a link to Moodle's "Contact site support" page,
     * if the Support availability setting allows them to use it.
     *
     * @return array|false Context for theme_gcweb/problembutton, or false to show no button.
     */
    protected function problem_report(): array|false {
        if (empty($this->config->showproblem)) {
            return false;
        }

        $url = $this->problem_button_url();
        if ($url === '' && (!isloggedin() || isguestuser())) {
            $supporturl = problem_report::support_form_url();
            if (!$supporturl) {
                return false;
            }
            $url = $supporturl->out(false);
        }
        if ($url !== '') {
            return ['url' => $url];
        }

        $problems = [];
        foreach (problem_report::PROBLEMS as $key => [$label, $detaillabel]) {
            $problems[] = [
                'key' => $key,
                'label' => get_string($label, 'theme_gcweb'),
                'detaillabel' => get_string($detaillabel, 'theme_gcweb'),
            ];
        }
        $this->page->requires->js_call_amd('theme_gcweb/problem_report', 'init');
        return ['form' => [
            'actionurl' => moodle_url::routed_path('/theme_gcweb/report-problem')->out(false),
            'sesskey' => sesskey(),
            'contextid' => $this->page->context->id,
            'pageurl' => $this->page->url->out(false),
            'pagetitle' => html_entity_decode(strip_tags($this->page->title), ENT_QUOTES | ENT_HTML5, 'UTF-8'),
            'problems' => $problems,
            'maxlength' => problem_report::MAXDETAIL,
        ]];
    }

    /**
     * "Report a problem" button URL setting, or an empty string if it isn't set.
     *
     * @return string
     */
    protected function problem_button_url(): string {
        // Not escaped: "&" between URL parameters must stay "&". Filtered so the URL can use filter tags.
        $url = format_string(
            $this->config->problembuttonurl ?? '',
            true,
            ['context' => context_system::instance(), 'escape' => false]
        );
        return $url === '' ? '' : (new moodle_url($url))->out(false);
    }

    /**
     * Link at the bottom of the footer: the Moodle logo on the site home page (Moodle branding setting),
     * or a link to the site home page or the course elsewhere (Home link setting).
     *
     * @return string HTML, or an empty string.
     */
    protected function home_link(): string {
        $setting = $this->page->pagetype === 'site-index' ? 'footershowmoodlelogo' : 'footershowhomelink';
        return empty($this->config->$setting) ? '' : $this->output->home_link();
    }

    /**
     * Block regions and the add block button.
     *
     * @return array
     */
    protected function blocks(): array {
        $addblockbutton = $this->output->addblockbutton('side-pre');

        $contentpre = $this->page->blocks->region_has_content('content-pre', $this->output)
            ? $this->output->blocks('content-pre') : '';
        $contentpost = $this->page->blocks->region_has_content('content-post', $this->output)
            ? $this->output->blocks('content-post') : '';

        $sidepre = $this->output->blocks('side-pre');
        $hassidepre = strpos($sidepre, 'data-block=') !== false;
        $sidepost = $this->output->blocks('side-post');
        $hassidepost = empty($this->page->layout_options['noblocks'])
            && $this->page->blocks->region_has_content('side-post', $this->output);
        $hasblocks = $hassidepre || $hassidepost || $addblockbutton !== '';

        // As in theme_boost, the drawer opens on the first visit to an activity with fake blocks, such as quiz navigation.
        $open = $hasblocks && ($this->output->firstview_fakeblocks() || self::block_drawer_open());

        // The drawer is rendered closed, and the script opens it, so that it can't close the course index on page load.
        if ($hasblocks) {
            $this->page->requires->js_call_amd('theme_gcweb/block_drawer', 'init', [$open]);
        }

        return [
            'addblockbutton' => $addblockbutton,
            'contentpreblocks' => $contentpre,
            'contentpostblocks' => $contentpost,
            'sidepreblocks' => $sidepre,
            'sidepostblocks' => $sidepost,
            'haspreblocks' => $hassidepre,
            'haspostblocks' => $hassidepost,
            'hasblocks' => $hasblocks,
            'blockdraweropen' => $open,
        ];
    }

    /**
     * Whether the block drawer is open.
     *
     * Unlike theme_boost, it starts open, so blocks stay visible as in earlier versions of GCWeb, until the user closes it.
     *
     * @return bool
     */
    public static function block_drawer_open(): bool {
        // Same comparison as theme_boost: the drawer JavaScript saves the preference as a boolean.
        return get_user_preferences(self::BLOCKDRAWER_PREFERENCE, true) == true;
    }
}
