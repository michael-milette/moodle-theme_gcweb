<?php
// This file is part of the GCWeb theme for Moodle - https://moodle.org/
//
// GCWeb is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// GCWeb is distributed in the hope that it will be useful,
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
 * @copyright 2026 TNG Consulting Inc.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\output;

/**
 * Tests for the GCWeb core renderer.
 *
 * @package theme_gcweb
 * @copyright 2026 TNG Consulting Inc.
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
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
        $this->assertStringNotContainsString(fullname($USER), $xpath->query('//*[contains(@class, "userbutton")]')->item(0)->textContent);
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
}
