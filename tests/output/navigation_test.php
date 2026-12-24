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

/**
 * Tests for the GCWeb navigation and page context.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(navigation::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(page_context::class)]
final class navigation_test extends \advanced_testcase {
    /**
     * Set up the global page for a course page, or a site page if no course is given, using the GCWeb theme.
     *
     * The global page is used because core_course_drawer() reads it.
     *
     * @param \stdClass|null $course The course, or null for a site page.
     * @param string $layout The page layout.
     * @return core_renderer The GCWeb core renderer for the page.
     */
    protected function setup_page(?\stdClass $course, string $layout): core_renderer {
        global $OUTPUT, $PAGE;

        $PAGE = new \moodle_page();
        if ($course) {
            $PAGE->set_url('/course/view.php', ['id' => $course->id]);
            $PAGE->set_course($course);
        } else {
            $PAGE->set_url('/user/profile.php');
            $PAGE->set_context(\core\context\system::instance());
        }
        $PAGE->set_pagelayout($layout);
        $PAGE->force_theme('gcweb');
        // Ask for the web renderer: in CLI, Moodle would return its CLI renderer.
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        return $OUTPUT;
    }

    /**
     * Build the navigation helper for the current global page.
     *
     * @param core_renderer $output The GCWeb core renderer for the page.
     * @return navigation
     */
    protected function navigation(core_renderer $output): navigation {
        global $PAGE;
        return new navigation($PAGE, $output, get_config('theme_gcweb'));
    }

    /**
     * The "primarynavitems" setting hides Moodle's own menu items on all pages, but never the custom menu items.
     */
    public function test_primary_items_hidden_by_site_setting(): void {
        global $CFG;

        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('enablemyhome', 1);
        set_config('enablemycourses', 1);
        set_config('custommenuitems', "Dashboard|/my/\nMy courses|/my/courses.php");

        // Never saved, as right after an upgrade: show all items.
        unset_config('primarynavitems', 'theme_gcweb');
        $keys = array_column($this->navigation($this->setup_page(null, 'standard'))->primary_items(), 'key');
        $this->assertContains('myhome', $keys);
        $this->assertContains('siteadminnode', $keys);

        set_config('primarynavitems', 'home,mycourses', 'theme_gcweb');
        $output = $this->setup_page(null, 'standard');
        $items = $this->navigation($output)->primary_items();
        $keys = array_column($items, 'key');
        $this->assertContains('home', $keys);
        $this->assertContains('mycourses', $keys);
        $this->assertNotContains('myhome', $keys);
        $this->assertNotContains('siteadminnode', $keys);
        $this->assertEmpty(end($items)['divider'] ?? false);

        // Custom menu items with the same names are still shown.
        $custommenu = $output->custom_menu();
        $this->assertStringContainsString('href="' . $CFG->wwwroot . '/my/"', $custommenu);
        $this->assertStringContainsString('href="' . $CFG->wwwroot . '/my/courses.php"', $custommenu);

        // Nothing checked: no Moodle items at all.
        set_config('primarynavitems', '', 'theme_gcweb');
        $this->assertSame([], $this->navigation($this->setup_page(null, 'standard'))->primary_items());

        // The guest-only Calendar item can be hidden too.
        $this->setGuestUser();
        set_config('primarynavitems', 'calendar', 'theme_gcweb');
        $keys = array_column($this->navigation($this->setup_page(null, 'standard'))->primary_items(), 'key');
        $this->assertContains('calendar', $keys);
        set_config('primarynavitems', 'home', 'theme_gcweb');
        $keys = array_column($this->navigation($this->setup_page(null, 'standard'))->primary_items(), 'key');
        $this->assertNotContains('calendar', $keys);
    }

    /**
     * Custom menu dividers become a line on the next item, never a list item of their own.
     */
    public function test_custom_menu_dividers_mark_next_item(): void {
        $this->resetAfterTest();
        set_config('custommenuitems', "Tools\n-###\n-One|/one.php\n-###\n-###\n-Two|/two.php\n-###");

        $html = $this->setup_page(null, 'standard')->custom_menu();
        $this->assertStringNotContainsString('dropdown-divider', $html);
        $this->assertSame(1, substr_count($html, 'gcweb-divider-before'));
        $this->assertMatchesRegularExpression('~<li role="presentation" class="gcweb-divider-before"><a[^>]*>Two</a>~', $html);
        $this->assertSame(3, substr_count($html, '<li'));
    }

    /**
     * The Register button only shows when visitors can create an account.
     */
    public function test_register_button_needs_self_registration(): void {
        $this->resetAfterTest();
        set_config('auth', 'email');
        set_config('showregister', 1, 'theme_gcweb');

        // Self registration disabled: no button, even if account creation on login is allowed.
        set_config('registerauth', '');
        set_config('authpreventaccountcreation', 0);
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertFalse($header['showregister']);

        // Email-based self registration: the button links to Moodle's sign-up page.
        set_config('registerauth', 'email');
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertTrue($header['showregister']);
        $this->assertSame((new \moodle_url('/login/signup.php'))->out(false), $header['registerurl']);

        // The theme setting can still hide it.
        set_config('showregister', 0, 'theme_gcweb');
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertFalse($header['showregister']);

        // A separate sign-up page shows the button even when Moodle's self registration is off.
        set_config('showregister', 1, 'theme_gcweb');
        set_config('registerauth', '');
        set_config('alternateregisterurl', 'https://example.com/signup', 'theme_gcweb');
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertTrue($header['showregister']);
        $this->assertSame('https://example.com/signup', $header['registerurl']);
    }

    /**
     * The Sign out button for OAuth2 users runs the alternate logout URL through the site's filters.
     *
     * This lets sites use filter tags in the URL, such as a session key or a different URL for each language.
     */
    public function test_alternate_logout_url_is_filtered(): void {
        $this->resetAfterTest();
        filter_set_global_state('multilang', TEXTFILTER_ON);
        filter_set_applies_to_strings('multilang', true);
        set_config('alternatelogouturl', '<span lang="en" class="multilang">https://idp.example.com/logout?lang=en</span>'
            . '<span lang="fr" class="multilang">https://idp.example.com/logout?lang=fr</span>', 'theme_gcweb');

        $this->setUser($this->getDataGenerator()->create_user(['auth' => 'oauth2']));
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertSame('https://idp.example.com/logout?lang=en', $header['signouturl']);

        // Other users still sign out through Moodle.
        $this->setUser($this->getDataGenerator()->create_user());
        $header = $this->setup_page(null, 'standard')->page_context()->header();
        $this->assertStringStartsWith((new \moodle_url('/login/logout.php'))->out(false), $header['signouturl']);
    }

    /**
     * The header shows the alternate logo for the page language, falls back to the English one,
     * and shows the Government of Canada signature when there is no alternate logo.
     * Saving a logo stores its size, so the header can make room for it.
     */
    public function test_alternate_logo(): void {
        global $CFG, $SESSION;
        require_once($CFG->dirroot . '/theme/gcweb/lib.php');

        $this->resetAfterTest();
        $fs = get_file_storage();
        $syscontextid = \core\context\system::instance()->id;
        // Upload and save a logo, as the admin setting does.
        $addlogo = function (string $setting, string $filename, string $viewbox) use ($fs, $syscontextid): void {
            $filerecord = ['contextid' => $syscontextid, 'component' => 'theme_gcweb', 'filearea' => $setting,
                'itemid' => 0, 'filepath' => '/', 'filename' => $filename];
            $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="' . $viewbox . '"></svg>';
            $fs->create_file_from_string($filerecord, $svg);
            set_config($setting, '/' . $filename, 'theme_gcweb');
            theme_gcweb_alternate_logo_updated('s_theme_gcweb_' . $setting);
        };
        $logo = function (string $lang): ?array {
            global $SESSION;
            $SESSION->forcelang = $lang;
            return $this->setup_page(null, 'standard')->page_context()->header()['alternatelogo'];
        };

        // No alternate logo: the template shows the signature.
        $this->assertNull($logo('en'));
        $this->assertNull($logo('fr_ca'));

        // Only a French logo: English pages keep the signature. A logo up to 40px high is shown at its own width.
        $addlogo('alternatelogofr', 'fr.svg', '0 0 300 30');
        $this->assertNull($logo('en'));
        $fr = $logo('fr_ca');
        $this->assertStringEndsWith('/theme_gcweb/alternatelogofr/' . theme_get_revision() . '/fr.svg', $fr['url']);
        $this->assertSame([300, 30, 300], [$fr['width'], $fr['height'], $fr['displaywidth']]);

        // Both logos: each language gets its own. A taller logo is shown 40px high, so it is narrower.
        $addlogo('alternatelogoen', 'en.svg', '0 0 874 54');
        $en = $logo('en');
        $this->assertStringEndsWith('/alternatelogoen/' . theme_get_revision() . '/en.svg', $en['url']);
        $this->assertSame([874, 54, 648], [$en['width'], $en['height'], $en['displaywidth']]);
        $this->assertStringEndsWith('/alternatelogofr/' . theme_get_revision() . '/fr.svg', $logo('fr')['url']);

        // Screen readers read the site name until the logo names are set.
        $this->assertSame(format_string(get_site()->fullname), $en['name']);
        set_config('alternatelogonameen', 'Science & Innovation Canada', 'theme_gcweb');
        set_config('alternatelogonamefr', 'Sciences et Innovation Canada', 'theme_gcweb');
        // The name in the page language comes first; the other is marked with its language.
        $nameen = 'Science &amp; Innovation Canada';
        $namefr = 'Sciences et Innovation Canada';
        $this->assertSame($nameen . ' / <span lang="fr">' . $namefr . '</span>', $logo('en')['name']);
        $this->assertSame($namefr . ' / <span lang="en">' . $nameen . '</span>', $logo('fr_ca')['name']);
        // A name in only one language is marked with its language on pages in the other language.
        set_config('alternatelogonameen', '', 'theme_gcweb');
        $this->assertSame('<span lang="fr">Sciences et Innovation Canada</span>', $logo('en')['name']);

        // Only an English logo: French pages use it too. Removing a logo removes its size.
        $fs->delete_area_files($syscontextid, 'theme_gcweb', 'alternatelogofr');
        set_config('alternatelogofr', '', 'theme_gcweb');
        theme_gcweb_alternate_logo_updated('s_theme_gcweb_alternatelogofr');
        $this->assertFalse(get_config('theme_gcweb', 'alternatelogofrwidth'));
        $this->assertStringEndsWith('/alternatelogoen/' . theme_get_revision() . '/en.svg', $logo('fr_ca')['url']);

        unset($SESSION->forcelang);
    }

    /**
     * When "shownavdrawer" is off, only users who can update the course see the course index.
     */
    public function test_course_index_visibility(): void {
        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $student = $generator->create_and_enrol($course, 'student');
        $teacher = $generator->create_and_enrol($course, 'editingteacher');

        set_config('shownavdrawer', 0, 'theme_gcweb');
        $this->setUser($student);
        $this->assertSame('', $this->navigation($this->setup_page($course, 'course'))->course_index());
        $this->setUser($teacher);
        $this->assertNotSame('', $this->navigation($this->setup_page($course, 'course'))->course_index());

        set_config('shownavdrawer', 1, 'theme_gcweb');
        $this->setUser($student);
        $this->assertNotSame('', $this->navigation($this->setup_page($course, 'course'))->course_index());

        $this->setGuestUser();
        $this->assertSame('', $this->navigation($this->setup_page($course, 'course'))->course_index());
    }

    /**
     * The course index starts open, as in Moodle, unless the user saved a choice.
     */
    public function test_course_index_open(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();

        $this->assertTrue($this->navigation($this->setup_page($course, 'course'))->course_index_open());

        set_user_preference(navigation::COURSEINDEX_PREFERENCE, false);
        $this->assertFalse($this->navigation($this->setup_page($course, 'course'))->course_index_open());
    }

    /**
     * The "homesecondarynav" setting decides who sees the Home page secondary navigation. Other pages always show it.
     */
    public function test_home_page_secondary_navigation_setting(): void {
        global $USER;

        $this->resetAfterTest();
        $generator = $this->getDataGenerator();
        $course = $generator->create_course();
        $user = $generator->create_user();
        $shown = function (): bool {
            return $this->navigation($this->setup_page(get_site(), 'frontpage'))->shows_secondary();
        };

        // Never saved, as right after an upgrade: only in edit mode.
        unset_config('homesecondarynav', 'theme_gcweb');
        $this->setAdminUser();
        $this->assertFalse($shown());
        $USER->editing = 1;
        $this->assertTrue($shown());

        set_config('homesecondarynav', navigation::HOMENAV_NEVER, 'theme_gcweb');
        $this->assertFalse($shown());
        $this->assertFalse($this->navigation($this->setup_page(get_site(), 'frontpage'))->overflow());

        set_config('homesecondarynav', navigation::HOMENAV_MANAGERS, 'theme_gcweb');
        $USER->editing = 0;
        $this->assertTrue($shown());
        $this->setUser($user);
        $this->assertFalse($shown());

        set_config('homesecondarynav', navigation::HOMENAV_ALWAYS, 'theme_gcweb');
        $this->assertTrue($shown());

        // Course pages are not affected.
        set_config('homesecondarynav', navigation::HOMENAV_NEVER, 'theme_gcweb');
        $this->setAdminUser();
        $this->assertTrue($this->navigation($this->setup_page($course, 'course'))->shows_secondary());
    }

    /**
     * The columns layout renders the primary navigation and the course index on a course page.
     */
    public function test_columns_layout_renders_navigation(): void {
        global $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['fullname' => 'Course & index']);

        $output = $this->setup_page($course, 'course');
        // Core loads the blocks in header() before the layout is built.
        $PAGE->blocks->load_blocks();
        $PAGE->blocks->create_all_block_instances();
        $html = $output->render_from_template('theme_gcweb/columns', $output->page_context()->layout());

        $this->assertStringContainsString('id="gcweb-courseindex"', $html);
        $this->assertStringContainsString('id="theme_boost-drawers-courseindex"', $html);
        $this->assertStringContainsString('show-drawer-left', $html);
        $this->assertStringContainsString('href="#gcweb-courseindex"', $html);
        // The drawer heading links to the course, like in Boost, and the name is escaped once.
        $courseurl = (new \moodle_url('/course/view.php', ['id' => $course->id]))->out();
        $this->assertMatchesRegularExpression(
            '~<(?:div|h2)\s+id="courseindexdrawerheading"[^>]*>\s*<a class="[^"]*courseindex-link[^"]*" href="' .
                preg_quote($courseurl, '~') . '">\s*Course &amp; index\s*</a>~',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/<ul class="list-inline menu" role="menubar">\s*<li role="presentation">\s*<a class="item"/',
            $html
        );
    }

    /**
     * The main menu bar (#wb-sm) is omitted when both primary navigation and the custom menu are empty.
     */
    public function test_empty_main_menu_is_omitted(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('primarynavitems', '', 'theme_gcweb');
        set_config('custommenuitems', '');

        $output = $this->setup_page(get_site(), 'frontpage');
        $header = $output->page_context()->header();
        $this->assertFalse($header['hasnavbar']);
        $this->assertStringNotContainsString('id="wb-sm"', $output->full_header());

        // Adding a custom menu item brings the menu bar back even with no primary nav items.
        set_config('custommenuitems', "Help|https://example.com\n");
        $output = $this->setup_page(get_site(), 'frontpage');
        $header = $output->page_context()->header();
        $this->assertTrue($header['hasnavbar']);
        $this->assertStringContainsString('id="wb-sm"', $output->full_header());
    }

    /**
     * The block drawer and its button only show when there are blocks, and the drawer starts open unless the user closed it.
     */
    public function test_columns_layout_renders_block_drawer(): void {
        global $USER;

        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course();
        $render = function () use ($course): string {
            global $PAGE;
            $output = $this->setup_page($course, 'course');
            $PAGE->blocks->load_blocks();
            $PAGE->blocks->create_all_block_instances();
            return $output->render_from_template('theme_gcweb/columns', $output->page_context()->layout());
        };
        $pageopen = '/<div id="page" class="[^"]*\bshow-drawer-right\b/';

        // No blocks, and not editing, so no add block button: no drawer.
        $html = $render();
        $this->assertStringNotContainsString('id="theme_boost-drawers-blocks"', $html);
        $this->assertStringNotContainsString('gcweb-blocks-toggle', $html);

        // In edit mode, the add block button is a block: the drawer shows, open by default.
        $USER->editing = 1;
        $html = $render();
        $this->assertStringContainsString('id="theme_boost-drawers-blocks"', $html);
        $this->assertStringContainsString('gcweb-blocks-toggle', $html);
        $this->assertMatchesRegularExpression($pageopen, $html);

        set_user_preference(page_context::BLOCKDRAWER_PREFERENCE, false);
        $html = $render();
        $this->assertStringContainsString('id="theme_boost-drawers-blocks"', $html);
        $this->assertDoesNotMatchRegularExpression($pageopen, $html);
    }
}
