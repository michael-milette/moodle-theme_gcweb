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

use core\router;
use core\router\util;
use core\url;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use theme_gcweb\output\page_not_found;

/**
 * Shows the GCWeb "Page not found" page instead of core's when the page uses GCWeb or a child theme.
 *
 * Replaces core's controller through the Dependency Injection container (see hook_callbacks). The class is
 * outside the route\controller namespace so that the router doesn't register a second /error route.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page_not_found_controller extends \core\route\controller\page_not_found_controller {
    /** @var router The routing engine (core keeps its copy private). */
    protected readonly router $gcwebrouter;

    /**
     * Constructor.
     *
     * @param router $gcwebrouter The router (core keeps its copy private).
     */
    public function __construct(router $gcwebrouter) {
        $this->gcwebrouter = $gcwebrouter;
        parent::__construct($gcwebrouter);
    }

    #[\Override]
    public function page_not_found_handler(
        ServerRequestInterface $request,
    ): ResponseInterface {
        global $OUTPUT;

        if (!self::uses_gcweb()) {
            return parent::page_not_found_handler($request);
        }

        page_not_found::setup_page();

        // The web server can ask for another status (such as 403) with ?code=.
        $code = $request->getQueryParams()['code'] ?? 404;
        $response = $this->gcwebrouter->get_app()->getResponseFactory()->createResponse($code);

        $mform = $this->get_message_form($response);
        if ($mform) {
            if ($this->process_message_form($mform)) {
                return util::redirect($response, new url('/'));
            }
            $mform->set_data([
                'referer' => $request->getHeaderLine('Referer'),
                'requested' => $request->getUri()->getPath(),
            ]);
        }

        $body = $response->getBody();
        $body->write($OUTPUT->header());
        $body->write($OUTPUT->render(new page_not_found()));
        $body->write($OUTPUT->supportemail(['class' => 'd-block mb-3']));
        if ($mform) {
            $body->write(\html_writer::tag('h2', get_string('sendmessage', 'error')));
            $body->write($mform->render());
        }
        $body->write($OUTPUT->footer());

        return $response;
    }

    /**
     * Whether the current page uses GCWeb or a theme based on it.
     *
     * Hook callbacks run whatever the site theme is, so other themes must keep core's page.
     *
     * @return bool
     */
    protected static function uses_gcweb(): bool {
        global $PAGE;
        // Reading the theme sets up the page, so give it the same URL and context core uses first.
        $PAGE->set_url('/error');
        $PAGE->set_context(\core\context\system::instance());
        $theme = $PAGE->theme;
        return $theme->name === 'gcweb' || in_array('gcweb', $theme->parents ?? []);
    }
}
