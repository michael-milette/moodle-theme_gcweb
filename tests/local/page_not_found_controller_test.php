<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_gcweb\local;

use GuzzleHttp\Psr7\ServerRequest;

/**
 * Tests for the GCWeb "Page not found" page.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(page_not_found_controller::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\theme_gcweb\output\page_not_found::class)]
final class page_not_found_controller_test extends \advanced_testcase {
    /**
     * Render Moodle's 404 page with the given theme, through the controller core gets from the DI container.
     *
     * @param string $theme Theme name.
     * @return \Psr\Http\Message\ResponseInterface
     */
    protected function render_404(string $theme): \Psr\Http\Message\ResponseInterface {
        global $OUTPUT, $PAGE;

        $controller = \core\di::get(\core\route\controller\page_not_found_controller::class);
        $this->assertInstanceOf(page_not_found_controller::class, $controller);

        $PAGE = new \moodle_page();
        $PAGE->set_course(get_site());
        $PAGE->force_theme($theme);
        // Set up the theme first; otherwise header() replaces $OUTPUT with the CLI renderer.
        $PAGE->initialise_theme_and_output();
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

        return $controller->page_not_found_handler(new ServerRequest('GET', '/missing'));
    }

    /**
     * GCWeb shows its own message, a link back to the site and a real 404 status.
     */
    public function test_gcweb_page_not_found(): void {
        global $SITE;
        $this->resetAfterTest();
        $SITE->fullname = 'GC & site';

        $response = $this->render_404('gcweb');
        $html = (string) $response->getBody();

        $this->assertSame(404, $response->getStatusCode());
        $this->assertMatchesRegularExpression('~<h1[^>]*>Page not found</h1>~', $html);
        $this->assertStringContainsString(get_string('pagenotfoundmessage', 'theme_gcweb'), $html);
        $this->assertStringContainsString('?redirect=0&amp;lang=en">GC &amp; site</a>', $html);
        $this->assertStringNotContainsString(get_string('pagenotexisttitle', 'error'), $html);
    }

    /**
     * When the web server passes on the missing address, the page keeps it and applies its ?lang=.
     */
    public function test_keeps_missing_address_and_language(): void {
        global $CFG, $PAGE, $SESSION;
        $this->resetAfterTest();
        $requesturi = $_SERVER['REQUEST_URI'] ?? null;
        $_SERVER['REDIRECT_STATUS'] = '404';
        $_SERVER['REQUEST_URI'] = parse_url($CFG->wwwroot, PHP_URL_PATH) . '/missing/page?lang=en';
        $_SERVER['REDIRECT_QUERY_STRING'] = 'lang=en';

        try {
            $html = (string) $this->render_404('gcweb')->getBody();
        } finally {
            unset($_SERVER['REDIRECT_STATUS'], $_SERVER['REDIRECT_QUERY_STRING']);
            $_SERVER['REQUEST_URI'] = $requesturi;
        }

        $this->assertSame('en', $SESSION->lang);
        $this->assertSame($CFG->wwwroot . '/missing/page', $PAGE->url->out(false));
        $this->assertSame('page-error', $PAGE->bodyid);
        $this->assertStringContainsString(get_string('pagenotfoundmessage', 'theme_gcweb'), $html);
    }

    /**
     * Other themes keep core's page.
     */
    public function test_other_theme_keeps_core_page(): void {
        $this->resetAfterTest();

        $html = (string) $this->render_404('boost')->getBody();

        $this->assertStringContainsString(get_string('pagenotexisttitle', 'error'), $html);
        $this->assertStringNotContainsString(get_string('pagenotfoundmessage', 'theme_gcweb'), $html);
    }
}
