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

namespace theme_gcweb\local;

use core\context\course as context_course;
use core\context\coursecat as context_coursecat;
use core\context\system as context_system;
use core\url;
use core_user;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\ServerRequest;
use stdClass;
use theme_gcweb\route\controller\problem_report as controller;

/**
 * Tests for "Report a problem on this page": who receives reports, and sending them.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(problem_report::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(controller::class)]
final class problem_report_test extends \advanced_testcase {
    /** @var stdClass A course in its own category. */
    protected stdClass $course;

    /** @var stdClass A student in the course. */
    protected stdClass $student;

    #[\Override]
    protected function setUp(): void {
        global $CFG;
        parent::setUp();
        $this->resetAfterTest();
        $CFG->supportemail = '';
        unset($CFG->supportuserid);

        $category = $this->getDataGenerator()->create_category();
        $this->course = $this->getDataGenerator()->create_course(['category' => $category->id]);
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
    }

    /**
     * Build a report from the student about the course.
     *
     * @param array $problems Problem types and details.
     * @param \core\context|null $context Context of the page. Defaults to the course.
     * @return problem_report
     */
    protected function report(array $problems, ?\core\context $context = null): problem_report {
        return new problem_report(
            $this->student,
            $context ?? context_course::instance($this->course->id),
            new url('/course/view.php', ['id' => $this->course->id]),
            'Course page',
            $problems,
        );
    }

    /**
     * Content problems go to the course's teachers, not to its students or non-editing teachers.
     */
    public function test_content_problem_goes_to_course_teachers(): void {
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->getDataGenerator()->create_and_enrol($this->course, 'teacher');
        $suspended = $this->getDataGenerator()->create_and_enrol(
            $this->course,
            'editingteacher',
            status: ENROL_USER_SUSPENDED,
        );

        $recipients = $this->report(['spelling' => ''])->get_recipients();

        $this->assertEquals([$teacher->id], array_keys($recipients));
        $this->assertSame(['spelling' => ''], $recipients[$teacher->id]->problems);
        $this->assertArrayNotHasKey($suspended->id, $recipients);
    }

    /**
     * Content problems go to one group only, the first found in this order: course teachers, category
     * teachers (closest category first), course managers, category managers, site managers.
     * Teachers assigned for the whole site never receive them.
     */
    public function test_course_recipients_order(): void {
        global $DB;
        $generator = $this->getDataGenerator();
        $parent = $generator->create_category();
        $child = $generator->create_category(['parent' => $parent->id]);
        $course = $generator->create_course(['category' => $child->id]);
        $teacherrole = $DB->get_field('role', 'id', ['shortname' => 'editingteacher']);
        $managerrole = $DB->get_field('role', 'id', ['shortname' => 'manager']);
        $contexts = [
            'course' => context_course::instance($course->id),
            'child' => context_coursecat::instance($child->id),
            'parent' => context_coursecat::instance($parent->id),
            'site' => context_system::instance(),
        ];

        // In the expected order. Each is removed in turn to reveal the next.
        $assignments = [];
        $order = [
            $teacherrole => ['course', 'child', 'parent'],
            $managerrole => ['course', 'child', 'parent', 'site'],
        ];
        foreach ($order as $roleid => $where) {
            foreach ($where as $name) {
                $user = $generator->create_user();
                role_assign($roleid, $user->id, $contexts[$name]);
                $assignments[] = [$roleid, $user->id, $contexts[$name]->id];
            }
        }
        role_assign($teacherrole, $generator->create_user()->id, $contexts['site']);

        foreach ($assignments as [$roleid, $userid, $contextid]) {
            $this->assertEquals([$userid], array_keys(problem_report::get_course_recipients($contexts['course'])));
            role_unassign($roleid, $userid, $contextid);
        }
        $this->assertSame([], problem_report::get_course_recipients($contexts['course']));
    }

    /**
     * Content problems with no one in the course go to support; outside a course they always do.
     */
    public function test_content_problem_falls_back_to_support(): void {
        global $CFG;

        // No support contact: every site administrator.
        $admins = array_keys(get_admins());
        $this->assertEquals($admins, array_keys($this->report(['wrong' => ''])->get_recipients()));

        // Support email address.
        $CFG->supportemail = 'support@example.com';
        $recipients = $this->report(['wrong' => ''])->get_recipients();
        $this->assertSame([core_user::SUPPORT_USER], array_keys($recipients));

        // A page outside any course, even with a teacher in the course.
        $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $recipients = $this->report(['outdated' => ''], context_system::instance())->get_recipients();
        $this->assertSame([core_user::SUPPORT_USER], array_keys($recipients));
    }

    /**
     * "Something is broken" goes to support, and the rest to the course. Each person gets one message.
     */
    public function test_problems_are_split_between_course_and_support(): void {
        global $CFG;
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $admin = get_admin();
        $CFG->supportuserid = $admin->id;
        $this->getDataGenerator()->enrol_user($admin->id, $this->course->id, 'editingteacher');

        $recipients = $this->report(['find' => 'Quiz', 'broken' => 'Video'])->get_recipients();

        $this->assertEqualsCanonicalizing([$teacher->id, $admin->id], array_keys($recipients));
        $this->assertSame(['find' => 'Quiz'], $recipients[$teacher->id]->problems);
        $this->assertSame(['broken' => 'Video', 'find' => 'Quiz'], $recipients[$admin->id]->problems);
    }

    /**
     * Unknown problem types are ignored, and details are cleaned and shortened.
     */
    public function test_problems_are_cleaned(): void {
        $report = $this->report([
            'other' => 'x',
            'find' => ' <b>Quiz</b> ' . str_repeat('a', 400),
            'broken' => '',
        ]);
        $problems = $report->get_problems();
        $this->assertSame(['broken', 'find'], array_keys($problems));
        $this->assertStringStartsWith('Quiz', $problems['find']);
        $this->assertSame(problem_report::MAXDETAIL, \core_text::strlen($problems['find']));
    }

    /**
     * People with an account get a notification; the support email address gets an email. Details are escaped.
     */
    public function test_send(): void {
        global $CFG;
        $teacher = $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $CFG->supportemail = 'support@example.com';
        $messages = $this->redirectMessages();
        $emails = $this->redirectEmails();

        $sent = $this->report(['spelling' => 'Tom & "Jerry"', 'broken' => 'Video'])->send();

        $this->assertSame(2, $sent);
        $messages = $messages->get_messages();
        $this->assertCount(1, $messages);
        $this->assertEquals($teacher->id, $messages[0]->useridto);
        $this->assertEquals('theme_gcweb', $messages[0]->component);
        $this->assertStringContainsString('Tom &amp; &quot;Jerry&quot;', $messages[0]->fullmessagehtml);
        $this->assertStringNotContainsString('Video', $messages[0]->fullmessagehtml);
        $emails = $emails->get_messages();
        $this->assertCount(1, $emails);
        $this->assertSame('support@example.com', $emails[0]->to);
        $this->assertStringContainsString('Video', quoted_printable_decode($emails[0]->body));
    }

    /**
     * Each person can send a limited number of reports per hour.
     */
    public function test_rate_limit(): void {
        $this->assertTrue(problem_report::can_send($this->student->id));
        for ($i = 0; $i < problem_report::MAXREPORTS; $i++) {
            problem_report::record_sent($this->student->id);
        }
        $this->assertFalse(problem_report::can_send($this->student->id));
        $this->assertTrue(problem_report::can_send($this->getDataGenerator()->create_user()->id));
    }

    /**
     * The controller answers the JavaScript module with JSON, and checks the form.
     */
    public function test_controller(): void {
        $this->getDataGenerator()->create_and_enrol($this->course, 'editingteacher');
        $this->setUser($this->student);
        $messages = $this->redirectMessages();
        $post = function (array $body): array {
            // Like the browser: PHP fills in $_POST, but the router passes no parsed body to the route.
            $_POST = $body;
            return json_decode((string) (new controller())->report_problem(
                (new ServerRequest('POST', '/report-problem', ['Accept' => 'application/json'])),
                new Response(),
            )->getBody(), true);
        };
        $body = [
            'sesskey' => sesskey(),
            'contextid' => context_course::instance($this->course->id)->id,
            'pageurl' => (new url('/course/view.php', ['id' => $this->course->id]))->out(false),
            'pagetitle' => 'Course page',
        ];

        $this->assertSame(
            ['success' => false, 'message' => get_string('problemreport_noproblem', 'theme_gcweb')],
            $post($body),
        );
        $this->assertSame(
            ['success' => false, 'message' => get_string('problemreport_failed', 'theme_gcweb')],
            $post(['sesskey' => 'wrong', 'problem' => ['spelling' => 1]] + $body),
        );
        $this->assertSame(
            ['success' => true, 'message' => get_string('problemreport_sent', 'theme_gcweb')],
            $post(['problem' => ['spelling' => 1], 'detail' => ['spelling' => 'Typo']] + $body),
        );
        $this->assertCount(1, $messages->get_messages());
        $_POST = [];
    }
}
