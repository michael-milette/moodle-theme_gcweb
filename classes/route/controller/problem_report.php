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

namespace theme_gcweb\route\controller;

use core\context;
use core\context\system as context_system;
use core\router\require_login;
use core\router\route;
use core\router\util;
use core\url;
use core_text;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use theme_gcweb\local\problem_report as report;

/**
 * Receives the "Report a problem on this page" form.
 *
 * Without JavaScript, the browser posts the form and is sent back to the page with a notification.
 * With JavaScript, the theme_gcweb/problem_report module posts it asking for JSON and shows the result
 * in the page.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class problem_report {
    use \core\router\route_controller;

    /**
     * Check and send a report.
     *
     * @param ServerRequestInterface $request
     * @param ResponseInterface $response
     * @return ResponseInterface
     */
    #[route(
        path: '/report-problem',
        method: ['POST'],
        requirelogin: new require_login(
            requirelogin: true,
            autologinguest: false,
        ),
    )]
    public function report_problem(
        ServerRequestInterface $request,
        ResponseInterface $response,
    ): ResponseInterface {
        global $USER, $SITE, $PAGE;

        // Moodle's router only passes JSON request bodies to routes, so it never gives this code the
        // posted HTML form. PHP still fills in $_POST, so read the form the usual Moodle way.
        $pageurl = optional_param('pageurl', '', PARAM_LOCALURL);
        $returnurl = $pageurl !== '' ? new url($pageurl) : new url('/');
        $wantsjson = str_contains($request->getHeaderLine('Accept'), 'application/json');

        $error = null;
        $ticked = optional_param_array('problem', [], PARAM_BOOL);
        $details = optional_param_array('detail', [], PARAM_TEXT);
        $problems = [];
        foreach (array_keys(report::PROBLEMS) as $type) {
            if (!empty($ticked[$type])) {
                $problems[$type] = (string) ($details[$type] ?? '');
            }
        }
        if (!confirm_sesskey() || isguestuser()) {
            $error = 'problemreport_failed';
        } else if (!$problems) {
            $error = 'problemreport_noproblem';
        } else if (!report::can_send($USER->id)) {
            $error = 'problemreport_toomany';
        }
        if ($error) {
            return $this->respond($response, $wantsjson, $returnurl, false, get_string($error, 'theme_gcweb'));
        }

        // Reports about a course the person can't access go to site support, not to the course.
        $context = context::instance_by_id(optional_param('contextid', 0, PARAM_INT), IGNORE_MISSING) ?: context_system::instance();
        $coursecontext = $context->get_course_context(false);
        if ($coursecontext && $coursecontext->instanceid != SITEID && !can_access_course(get_course($coursecontext->instanceid))) {
            $context = context_system::instance();
        }
        // Rendering the message needs a page context.
        $PAGE->set_context($context);

        $pagetitle = trim(optional_param('pagetitle', '', PARAM_TEXT));
        $pagetitle = core_text::substr($pagetitle !== '' ? $pagetitle : format_string($SITE->fullname), 0, 255);

        if (!(new report($USER, $context, $returnurl, $pagetitle, $problems))->send()) {
            return $this->respond($response, $wantsjson, $returnurl, false, get_string('problemreport_failed', 'theme_gcweb'));
        }
        report::record_sent($USER->id);
        return $this->respond($response, $wantsjson, $returnurl, true, get_string('problemreport_sent', 'theme_gcweb'));
    }

    /**
     * Tell the person how it went: as JSON for the JavaScript module, otherwise back on the page.
     *
     * @param ResponseInterface $response
     * @param bool $wantsjson Whether to answer with JSON.
     * @param url $returnurl Page to go back to.
     * @param bool $success Whether the report was sent.
     * @param string $message What to tell the person.
     * @return ResponseInterface
     */
    protected function respond(
        ResponseInterface $response,
        bool $wantsjson,
        url $returnurl,
        bool $success,
        string $message,
    ): ResponseInterface {
        if ($wantsjson) {
            $response->getBody()->write(json_encode(['success' => $success, 'message' => $message]));
            return $response->withHeader('Content-Type', 'application/json; charset=utf-8');
        }
        if ($success) {
            \core\notification::success($message);
        } else {
            \core\notification::error($message);
        }
        return util::redirect($response, $returnurl);
    }
}
