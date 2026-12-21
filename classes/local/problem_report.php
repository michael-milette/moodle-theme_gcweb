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

use core\context;
use core\context\system as context_system;
use core\url;
use core_text;
use core_user;
use stdClass;

/**
 * A "Report a problem on this page" report: who receives it, and sending it.
 *
 * Content problems (spelling, wrong or outdated information, can't find something) on a course page go
 * to one group of people, the first found in this order: the course's teachers, the teachers of the
 * closest category above it, the course's managers, the managers of the closest category, the site
 * managers. Teachers and managers are roles based on the editing teacher and manager archetypes that
 * have theme/gcweb:receiveproblemreports. Other problems, content problems outside a course, and
 * content problems with nobody to receive them, go to site support: the support user or support
 * email address if one is set, otherwise every site administrator.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class problem_report {
    /** @var string Capability of the people who receive content problems in a course. */
    public const CAPABILITY = 'theme/gcweb:receiveproblemreports';

    /** @var array<string, bool> Role archetypes that receive content problems, in order, and whether site-level roles count. */
    public const RECIPIENT_ARCHETYPES = [
        'editingteacher' => false,
        'manager' => true,
    ];

    /** @var array<string, string[]> Problem types, in form order, with their label and detail label string ids. */
    public const PROBLEMS = [
        'broken' => ['somethingisbroken', 'providemoredetail'],
        'spelling' => ['spellinggrammarmistakes', 'providemoredetail'],
        'wrong' => ['informationwrong', 'providemoredetail'],
        'outdated' => ['informationoutdated', 'providemoredetail'],
        'find' => ['notwhatlookingfor', 'describewhatlookingfor'],
    ];

    /** @var string[] Problem types that always go to site support. All others are content problems. */
    public const SUPPORT_PROBLEMS = ['broken'];

    /** @var int Maximum length of each problem's details. */
    public const MAXDETAIL = 300;

    /** @var int Maximum number of reports one person can send in PERIOD seconds. */
    public const MAXREPORTS = 10;

    /** @var int Length of the rate limit period, in seconds. */
    public const PERIOD = HOURSECS;

    /** @var array<string, string> The reported problems and their details, in form order. */
    protected array $problems = [];

    /**
     * Constructor.
     *
     * @param stdClass $reporter The user reporting the problem.
     * @param context $context Context of the page with the problem.
     * @param url $pageurl Address of the page with the problem.
     * @param string $pagetitle Title of the page with the problem (plain text).
     * @param array<string, string> $problems Problem types and their optional details. Unknown types are ignored.
     */
    public function __construct(
        /** @var stdClass The user reporting the problem. */
        protected stdClass $reporter,
        /** @var context Context of the page with the problem. */
        protected context $context,
        /** @var url Address of the page with the problem. */
        protected url $pageurl,
        /** @var string Title of the page with the problem (plain text). */
        protected string $pagetitle,
        array $problems,
    ) {
        foreach (array_keys(self::PROBLEMS) as $type) {
            if (array_key_exists($type, $problems)) {
                $detail = trim(clean_param((string) $problems[$type], PARAM_TEXT));
                $this->problems[$type] = core_text::substr($detail, 0, self::MAXDETAIL);
            }
        }
    }

    /**
     * The reported problems and their details, in form order.
     *
     * @return array<string, string>
     */
    public function get_problems(): array {
        return $this->problems;
    }

    /**
     * The people who look after the course that a page belongs to.
     *
     * Returns the first group found, in this order: teachers in the course, teachers in the closest
     * category above it (then the next category up, and so on), managers in the course, managers in
     * the closest category, site managers. Teachers and managers are users with a role based on the
     * editing teacher or manager archetype, assigned there, that gives them the capability.
     * Suspended accounts and suspended enrolments are left out.
     *
     * @param context $context Context of the page.
     * @return stdClass[] Users, by id. Empty outside courses, on the site home page, or if nobody is found.
     */
    public static function get_course_recipients(context $context): array {
        global $DB;

        $coursecontext = $context->get_course_context(false);
        if (!$coursecontext || $coursecontext->instanceid == SITEID) {
            return [];
        }

        // Users with the capability, taking role overrides and prohibitions into account.
        $suspended = get_suspended_userids($coursecontext, true);
        $users = array_filter(
            get_users_by_capability($coursecontext, self::CAPABILITY, 'u.*'),
            fn(stdClass $user): bool => empty($user->suspended) && !isset($suspended[$user->id]),
        );
        [$roleids] = get_roles_with_cap_in_context($coursecontext, self::CAPABILITY);
        if (!$users || !$roleids) {
            return [];
        }

        // The course, then each category above it, closest first, then the site.
        $contextids = $coursecontext->get_parent_context_ids(true);

        [$usersql, $params] = $DB->get_in_or_equal(array_keys($users), SQL_PARAMS_NAMED, 'user');
        [$rolesql, $roleparams] = $DB->get_in_or_equal(array_keys($roleids), SQL_PARAMS_NAMED, 'role');
        [$contextsql, $contextparams] = $DB->get_in_or_equal($contextids, SQL_PARAMS_NAMED, 'ctx');
        [$archetypesql, $archetypeparams] = $DB->get_in_or_equal(
            array_keys(self::RECIPIENT_ARCHETYPES),
            SQL_PARAMS_NAMED,
            'archetype',
        );
        $assignments = $DB->get_recordset_sql(
            "SELECT ra.id, ra.contextid, ra.userid, r.archetype
               FROM {role_assignments} ra
               JOIN {role} r ON r.id = ra.roleid
              WHERE ra.userid $usersql AND ra.roleid $rolesql AND ra.contextid $contextsql AND r.archetype $archetypesql",
            $params + $roleparams + $contextparams + $archetypeparams,
        );
        $found = [];
        foreach ($assignments as $assignment) {
            $found[$assignment->archetype][$assignment->contextid][$assignment->userid] = $users[$assignment->userid];
        }
        $assignments->close();

        $systemcontextid = context_system::instance()->id;
        foreach (self::RECIPIENT_ARCHETYPES as $archetype => $sitelevel) {
            foreach ($contextids as $contextid) {
                if (($sitelevel || $contextid != $systemcontextid) && !empty($found[$archetype][$contextid])) {
                    return $found[$archetype][$contextid];
                }
            }
        }
        return [];
    }

    /**
     * Site support: the support user or support email address if one is set, otherwise every site administrator.
     *
     * @return stdClass[] Users, by id. The support email address is a stand-in user record.
     */
    public static function get_support_recipients(): array {
        global $CFG;

        if (!empty($CFG->supportuserid) || !empty($CFG->supportemail)) {
            $support = core_user::get_support_user();
            return [$support->id => $support];
        }
        return array_filter(get_admins(), fn(stdClass $admin): bool => empty($admin->suspended));
    }

    /**
     * Who receives the report, and which of the problems each of them receives.
     *
     * Each person appears once, even if they receive problems for more than one reason.
     *
     * @return stdClass[] By user id, objects with "user" (the user record) and "problems" (type => details).
     */
    public function get_recipients(): array {
        $supportproblems = array_intersect_key($this->problems, array_flip(self::SUPPORT_PROBLEMS));
        $contentproblems = array_diff_key($this->problems, $supportproblems);

        $recipients = [];
        $add = function (array $users, array $problems) use (&$recipients): void {
            foreach ($users as $user) {
                $recipients[$user->id] ??= (object) ['user' => $user, 'problems' => []];
                $recipients[$user->id]->problems += $problems;
            }
        };
        if ($contentproblems) {
            $add(self::get_course_recipients($this->context) ?: self::get_support_recipients(), $contentproblems);
        }
        if ($supportproblems) {
            $add(self::get_support_recipients(), $supportproblems);
        }
        // List each person's problems in form order.
        foreach ($recipients as $recipient) {
            $recipient->problems = array_intersect_key($this->problems, $recipient->problems);
        }
        return $recipients;
    }

    /**
     * Send the report to everyone who should receive it.
     *
     * @return int How many people it was sent to.
     */
    public function send(): int {
        $sent = 0;
        foreach ($this->get_recipients() as $recipient) {
            $sent += (int) $this->send_to($recipient->user, $recipient->problems);
        }
        return $sent;
    }

    /**
     * Send the report to one person, in their language.
     *
     * People with an account get a Moodle notification, which also goes by email if their notification
     * preferences say so. The support email address gets an email.
     *
     * @param stdClass $user The person receiving the report.
     * @param array<string, string> $problems The problems they receive, type => details.
     * @return bool Whether it was sent.
     */
    protected function send_to(stdClass $user, array $problems): bool {
        global $CFG, $OUTPUT, $SITE;

        // The support email address has no language of its own, so it gets the site's default language.
        $previouslanguage = force_current_language(!empty($user->lang) ? $user->lang : $CFG->lang);
        try {
            $a = (object) [
                'name' => fullname($this->reporter),
                'page' => $this->pagetitle,
                'site' => format_string($SITE->shortname, true, ['context' => context_system::instance()]),
            ];
            $subject = get_string('problemreport_subject', 'theme_gcweb', $a);
            $html = $OUTPUT->render_from_template('theme_gcweb/problem_report_message', $this->message_data($problems));
            $text = html_to_text($html);

            if (!core_user::is_real_user($user->id)) {
                // The support email address has no account, so it can only get an email.
                return email_to_user($user, $this->reporter, $subject, $text, $html, usetrueaddress: false);
            }

            $message = new \core\message\message();
            $message->component = 'theme_gcweb';
            $message->name = 'problemreport';
            $message->userfrom = $this->reporter;
            $message->userto = $user;
            $message->subject = $subject;
            $message->fullmessage = $text;
            $message->fullmessageformat = FORMAT_PLAIN;
            $message->fullmessagehtml = $html;
            $message->smallmessage = get_string('problemreport_small', 'theme_gcweb', $a);
            $message->notification = 1;
            $message->contexturl = $this->pageurl->out(false);
            $message->contexturlname = $this->pagetitle;
            $coursecontext = $this->context->get_course_context(false);
            $message->courseid = $coursecontext ? $coursecontext->instanceid : SITEID;
            return (bool) message_send($message);
        } finally {
            force_current_language($previouslanguage);
        }
    }

    /**
     * Context for the theme_gcweb/problem_report_message template.
     *
     * @param array<string, string> $problems The problems to list, type => details.
     * @return array
     */
    protected function message_data(array $problems): array {
        $data = [
            'reportername' => fullname($this->reporter),
            'reporterurl' => (new url('/user/profile.php', ['id' => $this->reporter->id]))->out(false),
            'pagetitle' => $this->pagetitle,
            'pageurl' => $this->pageurl->out(false),
            'coursename' => '',
            'problems' => [],
        ];

        $coursecontext = $this->context->get_course_context(false);
        if ($coursecontext && $coursecontext->instanceid != SITEID) {
            // Already formatted and escaped by format_string().
            $data['coursename'] = $coursecontext->get_context_name(false, false, true);
            $data['courseurl'] = $coursecontext->get_url()->out(false);
        }

        foreach (self::PROBLEMS as $type => [$label]) {
            if (array_key_exists($type, $problems)) {
                $data['problems'][] = ['label' => get_string($label, 'theme_gcweb'), 'detail' => $problems[$type]];
            }
        }
        return $data;
    }

    /**
     * Whether a person may send another report now. Limits each person to MAXREPORTS per PERIOD.
     *
     * @param int $userid The person reporting.
     * @return bool
     */
    public static function can_send(int $userid): bool {
        return count(self::recent_reports($userid)) < self::MAXREPORTS;
    }

    /**
     * Note that a person has just sent a report.
     *
     * @param int $userid The person reporting.
     */
    public static function record_sent(int $userid): void {
        $times = self::recent_reports($userid);
        $times[] = time();
        \cache::make('theme_gcweb', 'problemreports')->set($userid, $times);
    }

    /**
     * When a person sent the reports still counted by the rate limit.
     *
     * @param int $userid The person reporting.
     * @return int[] Timestamps.
     */
    protected static function recent_reports(int $userid): array {
        $since = time() - self::PERIOD;
        $times = \cache::make('theme_gcweb', 'problemreports')->get($userid) ?: [];
        return array_values(array_filter((array) $times, fn($time): bool => $time > $since));
    }

    /**
     * Address of Moodle's "Contact site support" page, for people who aren't signed in.
     *
     * Follows the same rules as core_renderer::supportemail(): no address if the Support availability
     * setting doesn't allow this person, and the Support page setting replaces the built-in form.
     *
     * @return url|null
     */
    public static function support_form_url(): ?url {
        global $CFG;

        $availability = $CFG->supportavailability ?? CONTACT_SUPPORT_DISABLED;
        if (
            $availability == CONTACT_SUPPORT_DISABLED ||
            ($availability == CONTACT_SUPPORT_AUTHENTICATED && (!isloggedin() || isguestuser()))
        ) {
            return null;
        }
        return new url(!empty($CFG->supportpage) ? $CFG->supportpage : '/user/contactsitesupport.php');
    }
}
