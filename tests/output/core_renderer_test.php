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
 * Core renderer tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\output;

/**
 * Tests for the GCWeb core renderer.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(core_renderer::class)]
final class core_renderer_test extends \advanced_testcase {
    /**
     * Render the user menu for a logged-in user with the given theme settings.
     *
     * @param bool $showprofile Value of the "Show Profile link" setting.
     * @param bool $showlogout Value of the "Show Log Out link" setting.
     * @return string The user menu HTML.
     */
    protected function render_user_menu(bool $showprofile, bool $showlogout): string {
        global $OUTPUT, $PAGE;

        set_config('customusermenuitems', "profile,moodle|/user/profile.php\ngrades,grades|/grade/report/mygrades.php");
        set_config('showumprofilelink', (int) $showprofile, 'theme_gcweb');
        set_config('showumlogoutlink', (int) $showlogout, 'theme_gcweb');
        $this->setUser($this->getDataGenerator()->create_user());

        $PAGE = new \moodle_page();
        $PAGE->set_url('/my/');
        $PAGE->set_context(\core\context\system::instance());
        $PAGE->force_theme('gcweb');
        // Ask for the web renderer: in CLI, Moodle would return its CLI renderer. Core reads the global $OUTPUT.
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        return $OUTPUT->user_menu();
    }

    /**
     * Both links are in the user menu when the settings are on.
     */
    public function test_user_menu_shows_links_when_enabled(): void {
        $this->resetAfterTest();

        $html = $this->render_user_menu(true, true);

        $this->assertStringContainsString('data-title="profile,moodle"', $html);
        $this->assertStringContainsString('data-title="logout,moodle"', $html);
    }

    /**
     * Like Boost, the user menu button shows the first name, not the full name.
     */
    public function test_user_menu_button_shows_first_name(): void {
        global $USER;
        $this->resetAfterTest();

        $html = $this->render_user_menu(true, true);

        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOERROR);
        $xpath = new \DOMXPath($dom);
        $firstname = $xpath->query('//*[contains(@class, "userbutton")]//*[contains(@class, "userfirstname")]')->item(0);
        $this->assertNotNull($firstname);
        $this->assertSame($USER->firstname, $firstname->textContent);
        $userbutton = $xpath->query('//*[contains(@class, "userbutton")]')->item(0);
        $this->assertStringNotContainsString(fullname($USER), $userbutton->textContent);
    }

    /**
     * The breadcrumb trail is complete, including the course and section that Boost leaves out.
     */
    public function test_navbar_shows_full_trail(): void {
        global $OUTPUT, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['shortname' => 'GCWEBBC']);
        $page = $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'name' => 'Breadcrumb page']);
        set_config('breadcrumbcurrentpage', 1, 'theme_gcweb');

        $PAGE = new \moodle_page();
        $PAGE->set_cm(get_coursemodule_from_id('page', $page->cmid), $course);
        $PAGE->set_url('/mod/page/view.php', ['id' => $page->cmid]);
        $PAGE->set_pagelayout('incourse');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

        $html = $OUTPUT->navbar();

        $this->assertStringContainsString('GCWEBBC', $html);
        $this->assertStringContainsString('Breadcrumb page', $html);
        $this->assertStringContainsString('aria-current="page"', $html);
    }

    /**
     * Set up a page for the breadcrumb tests and return the renderer.
     *
     * @param string $url Page address.
     * @param array $params Page address parameters.
     * @param string $pagetype Page type.
     * @param \stdClass|null $course Course of the page, or null for the site.
     * @return core_renderer
     */
    protected function breadcrumb_page(
        string $url,
        array $params,
        string $pagetype,
        ?\stdClass $course = null
    ): core_renderer {
        global $OUTPUT, $PAGE;

        // Show the whole trail unless a test changes these settings.
        set_config('breadcrumbhome', breadcrumbs::HOME_SHOW, 'theme_gcweb');
        set_config('breadcrumbcurrentpage', 1, 'theme_gcweb');

        $PAGE = new \moodle_page();
        if ($course) {
            $PAGE->set_course($course);
        } else {
            $PAGE->set_context(\core\context\system::instance());
        }
        $PAGE->set_url($url, $params);
        $PAGE->set_pagetype($pagetype);
        $PAGE->set_pagelayout('admin');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        return $OUTPUT;
    }

    /**
     * The text of the first breadcrumb item ("Home" or "Dashboard", depending on the site's home page).
     *
     * @return string
     */
    protected function home_text(): string {
        global $PAGE;
        return $PAGE->navigation->text;
    }

    /**
     * The text of each breadcrumb item, in order.
     *
     * @param string $html Breadcrumb HTML.
     * @return string[]
     */
    protected function breadcrumb_texts(string $html): array {
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOERROR);
        $texts = [];
        foreach ($dom->getElementsByTagName('li') as $li) {
            $texts[] = trim($li->textContent);
        }
        return $texts;
    }

    /**
     * Site administration pages get their trail from the admin tree, found by section name.
     */
    public function test_navbar_admin_pages(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $admin = get_string('administrationsite');

        $output = $this->breadcrumb_page('/admin/category.php', ['category' => 'appearance'], 'admin-setting-appearance');
        $home = $this->home_text();
        $this->assertSame([$home, $admin, get_string('appearance', 'admin')], $this->breadcrumb_texts($output->navbar()));
    }

    /**
     * Site administration pages outside admin/ are found in the admin tree by their address.
     */
    public function test_navbar_admin_page_found_by_address(): void {
        $this->resetAfterTest();
        $this->setAdminUser();

        $output = $this->breadcrumb_page('/cohort/index.php', [], 'admin-cohort-index');
        $this->assertSame(
            [
                $this->home_text(),
                get_string('administrationsite'),
                get_string('users', 'admin'),
                get_string('accounts', 'admin'),
                get_string('cohorts', 'cohort'),
            ],
            $this->breadcrumb_texts($output->navbar())
        );
    }

    /**
     * Pages that Moodle leaves without a trail get the steps that lead to them.
     */
    public function test_navbar_fixed_trails(): void {
        global $USER;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['shortname' => 'GCWEBBC']);

        $output = $this->breadcrumb_page('/user/edit.php', ['id' => $USER->id], 'user-edit');
        $this->assertSame(
            [$this->home_text(), get_string('profile'), get_string('editmyprofile')],
            $this->breadcrumb_texts($output->navbar())
        );

        $output = $this->breadcrumb_page('/user/index.php', ['id' => $course->id], 'course-view-participants', $course);
        $texts = $this->breadcrumb_texts($output->navbar());
        $this->assertSame(['GCWEBBC', get_string('participants')], array_slice($texts, -2));
    }

    /**
     * By default the first item shows the site name and the current page is left out, as on Canada.ca.
     */
    public function test_navbar_default_settings(): void {
        global $SITE;

        $this->resetAfterTest();
        $this->setAdminUser();
        $output = $this->breadcrumb_page('/user/edit.php', [], 'user-edit');
        unset_config('breadcrumbhome', 'theme_gcweb');
        unset_config('breadcrumbcurrentpage', 'theme_gcweb');

        $html = $output->navbar();

        $this->assertSame([$SITE->fullname, get_string('profile')], $this->breadcrumb_texts($html));
        $this->assertStringNotContainsString('aria-current', $html);

        set_config('breadcrumbhome', breadcrumbs::HOME_HIDE, 'theme_gcweb');
        $this->assertSame([get_string('profile')], $this->breadcrumb_texts($output->navbar()));
    }

    /**
     * The "Pre-breadcrumbs" setting adds the administrator's items before "Home".
     */
    public function test_navbar_prebreadcrumbs(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('prebreadcrumbs', '<li><a href="https://example.com/">Example department</a></li>', 'theme_gcweb');

        $output = $this->breadcrumb_page('/user/edit.php', [], 'user-edit');
        $texts = $this->breadcrumb_texts($output->navbar());

        $this->assertSame(['Example department', $this->home_text()], array_slice($texts, 0, 2));
    }

    /**
     * The main menu "More" item and its script are added unless the "mainmenumore" setting is off.
     */
    public function test_full_header_main_menu_more(): void {
        global $OUTPUT, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();

        // Never saved, as right after an upgrade, then on, then off.
        foreach ([[null, true], [1, true], [0, false]] as [$setting, $expected]) {
            if ($setting === null) {
                unset_config('mainmenumore', 'theme_gcweb');
            } else {
                set_config('mainmenumore', $setting, 'theme_gcweb');
            }
            $PAGE = new \moodle_page();
            $PAGE->set_url('/my/');
            $PAGE->set_context(\core\context\system::instance());
            $PAGE->force_theme('gcweb');
            $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

            $html = $OUTPUT->full_header();
            $js = $PAGE->requires->get_end_code();

            $this->assertSame($expected, str_contains($html, 'data-region="gcweb-moremenu"'));
            $this->assertSame($expected, str_contains($js, 'theme_gcweb/main_menu_more'));
        }
    }

    /**
     * Turned-off links are left out of the HTML, not just hidden, with no stray dividers.
     */
    public function test_user_menu_leaves_out_disabled_links(): void {
        $this->resetAfterTest();

        $html = $this->render_user_menu(false, false);

        $this->assertStringNotContainsString('data-title="profile,moodle"', $html);
        $this->assertStringNotContainsString('data-title="logout,moodle"', $html);
        $this->assertStringNotContainsString('/login/logout.php', $html);
        $this->assertStringContainsString('data-title="grades,grades"', $html);
        $this->assertStringContainsString('data-title="preferences,moodle"', $html);

        // No divider is left at the start or end of the menu.
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOERROR);
        $menu = (new \DOMXPath($dom))->query('//*[@role="menu"]')->item(0);
        $this->assertSame('a', $menu->firstElementChild->tagName);
        $this->assertSame('a', $menu->lastElementChild->tagName);
    }

    /**
     * Render the login page form with the GCWeb theme.
     *
     * @return string The login form HTML.
     */
    protected function render_login_form(): string {
        global $OUTPUT, $PAGE;

        $PAGE = new \moodle_page();
        $PAGE->set_url('/login/index.php');
        $PAGE->set_context(\core\context\system::instance());
        $PAGE->set_pagelayout('login');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        return $OUTPUT->render(new \core_auth\output\login(get_enabled_auth_plugins(), ''));
    }

    /**
     * The login form has the Moodle 5.3 features: cookies notice dialogue, show password button and
     * double-submit protection.
     */
    public function test_login_form_has_moodle_features(): void {
        global $PAGE;
        $this->resetAfterTest();
        set_config('loginpasswordtoggle', 1);

        $html = $this->render_login_form();
        $js = $PAGE->requires->get_end_code();

        $this->assertStringContainsString('id="directlogin"', $html);
        $this->assertStringContainsString('data-modal="alert"', $html);
        $this->assertStringContainsString('cookiesenabled_help_html', $html);
        $this->assertStringContainsString('core/togglesensitive', $js);
        $this->assertStringContainsString('core_form/submit', $js);
        $this->assertStringContainsString('core/utility', $js);
    }

    /**
     * ?local=1 shows the hidden login form, and keeps showing it in the session until ?local=0.
     */
    public function test_login_form_shown_by_local_param(): void {
        $this->resetAfterTest();
        set_config('showloginform', 0);
        $this->assertStringNotContainsString('id="directlogin"', $this->render_login_form());

        $_GET['local'] = '1';
        $this->assertStringContainsString('id="directlogin"', $this->render_login_form());

        unset($_GET['local']);
        $this->assertStringContainsString('id="directlogin"', $this->render_login_form());

        $_GET['local'] = '0';
        $html = $this->render_login_form();
        unset($_GET['local']);
        $this->assertStringNotContainsString('id="directlogin"', $html);
    }

    /**
     * With self registration on, the sign-up link is under the login form. The "Is this your first time here?"
     * box only shows when an admin has entered login instructions.
     */
    public function test_login_form_first_time_box(): void {
        $this->resetAfterTest();
        set_config('registerauth', 'email');

        set_config('auth_instructions', '');
        $html = $this->render_login_form();
        $this->assertStringContainsString('class="login-signup"', $html);
        $this->assertStringNotContainsString(get_string('firsttime'), $html);

        set_config('auth_instructions', 'Use your work email address.');
        $html = $this->render_login_form();
        $this->assertStringContainsString(get_string('firsttime'), $html);
        $this->assertStringContainsString('Use your work email address.', $html);
        $this->assertStringNotContainsString(get_string('startsignup'), $html);
    }

    /**
     * Pages have one main landmark: the layout's <main> element, without core's role="main" wrapper inside it.
     */
    public function test_page_has_one_main_landmark(): void {
        global $OUTPUT, $PAGE;
        $this->resetAfterTest();

        $PAGE = new \moodle_page();
        $PAGE->set_course(get_site());
        $PAGE->set_url('/my/');
        $PAGE->set_context(\core\context\system::instance());
        $PAGE->set_pagelayout('standard');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

        $html = $OUTPUT->header();

        $this->assertSame(1, substr_count($html, 'role="main"'));
        $this->assertStringContainsString('<main role="main"', $html);
        $this->assertStringContainsString('<div data-region="gcweb-main-content">', $html);
    }

    /**
     * The H1 doesn't repeat the site name that Moodle adds to the end of page titles.
     */
    public function test_page_heading_leaves_out_site_name(): void {
        global $CFG, $SITE;
        $this->resetAfterTest();
        $SITE->shortname = 'GCSHORT';
        $SITE->fullname = 'GC full name';

        $render = function (string $title, bool $appendsitename = true): string {
            global $OUTPUT, $PAGE;
            $PAGE = new \moodle_page();
            $PAGE->set_url('/my/');
            $PAGE->set_context(\core\context\system::instance());
            $PAGE->set_pagelayout('mydashboard');
            $PAGE->set_title($title, $appendsitename);
            $PAGE->force_theme('gcweb');
            $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
            return $OUTPUT->pageheading($PAGE->title);
        };

        $this->assertSame('Dashboard', $render('Dashboard'));
        $this->assertSame('Dashboard', $render('Dashboard | Other', false));
        $this->assertSame('Dashboard', $render('GCSHORT: Dashboard', false));
        $CFG->sitenameintitle = 'fullname';
        $this->assertSame('Dashboard', $render('Dashboard'));
    }

    /**
     * The name added to the H1 for another user's page is escaped, and only shown to someone who may see that user.
     */
    public function test_page_heading_user_name(): void {
        global $DB;
        $this->resetAfterTest();

        $other = $this->getDataGenerator()->create_user(['lastname' => 'Lee']);
        $DB->set_field('user', 'firstname', '<b>Ann</b>', ['id' => $other->id]);
        $render = function () use ($other): string {
            global $OUTPUT, $PAGE;
            $PAGE = new \moodle_page();
            $PAGE->set_url('/blog/index.php', ['userid' => $other->id]);
            $PAGE->set_context(\core\context\system::instance());
            $PAGE->set_pagelayout('standard');
            $PAGE->set_pagetype('blog-index');
            $PAGE->force_theme('gcweb');
            $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
            return $OUTPUT->pageheading('Blog');
        };

        $originalget = $_GET;
        try {
            $_GET = ['userid' => $other->id];
            $this->setAdminUser();
            $this->assertStringEndsWith(' (&lt;b&gt;Ann&lt;/b&gt; Lee)', $render());

            $this->setUser($this->getDataGenerator()->create_user());
            $this->assertStringNotContainsString('Ann', $render());
        } finally {
            $_GET = $originalget;
        }
    }

    /**
     * A level 2 heading that only repeats the H1 is left out once; other headings are kept.
     */
    public function test_heading_leaves_out_copy_of_page_heading(): void {
        global $OUTPUT, $PAGE;
        $this->resetAfterTest();

        $PAGE = new \moodle_page();
        $PAGE->set_url('/my/');
        $PAGE->set_context(\core\context\system::instance());
        $PAGE->set_pagelayout('mydashboard');
        $PAGE->set_title('Debugging');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

        $this->assertSame('Debugging', $OUTPUT->pageheading($PAGE->title));
        $this->assertStringContainsString('Debugging', $OUTPUT->heading('Debugging', 3));
        $this->assertStringContainsString('Other', $OUTPUT->heading('Other'));
        $this->assertSame('', $OUTPUT->heading(' debugging '));
        $this->assertStringContainsString('Debugging', $OUTPUT->heading('Debugging'));
    }

    /**
     * The "Services and support" link uses the theme setting, is removed when it is empty and is for site admins only.
     */
    public function test_services_support_link(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $output = $this->breadcrumb_page('/my/', [], 'my-index');

        set_config('servicesandsupporturl', 'https://example.com/help', 'theme_gcweb');
        $this->assertStringContainsString('href="https://example.com/help"', $output->services_support_link());

        set_config('servicesandsupporturl', '', 'theme_gcweb');
        $this->assertSame('', $output->services_support_link());

        set_config('servicesandsupporturl', 'https://example.com/help', 'theme_gcweb');
        $this->setUser($this->getDataGenerator()->create_user());
        $this->assertSame('', $output->services_support_link());
    }
}
