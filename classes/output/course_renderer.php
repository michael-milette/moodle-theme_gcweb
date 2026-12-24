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

/**
 * Course renderer.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc. - www.tngconsulting.ca
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @copyright 2016 Frédéric Massart - FMCorz.net
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\output\core;

defined('MOODLE_INTERNAL') || die();

use moodle_url;
use lang_string;
use coursecat_helper;
use core_course_category;
use stdClass;
use core_course_list_element;
use context_course;
use context_coursecat;
use context_system;
use pix_url;
use html_writer;
use heading;
use pix_icon;
use image_url;
use single_select;

// Load libraries.
require_once($CFG->dirroot . '/course/renderer.php');

/**
 * Course renderer class.
 *
 * @package theme_gcweb
 * @author  Michael Milette - TNG Consulting Inc. <www.tngconsulting.ca>
 * @author  Frédéric Massart - <FMCorz.net>
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_renderer extends \core_course_renderer {
    /** @var int Number of categories rendered. */
    protected $countcategories = 0;

    /** @var int Course summary setting: none. */
    const SUMMARY_NONE = 0;
    /** @var int Course summary setting: short (first lines, with a "Show more" button). */
    const SUMMARY_SHORT = 1;
    /** @var int Course summary setting: medium (more lines, with a "Show more" button). */
    const SUMMARY_MEDIUM = 2;
    /** @var int Course summary setting: full length. */
    const SUMMARY_FULL = 3;

    /** @var bool Whether the card summary JavaScript has been added to the page. */
    protected $cardsummaryjs = false;

    /**
     * Get the course summary length setting (cardsummary).
     *
     * Before it became a list, the setting was a checkbox: 0 still means none, and 1 means short.
     *
     * @return int One of the SUMMARY_* constants.
     */
    protected function summary_length(): int {
        $length = (int) ($this->page->theme->settings->cardsummary ?? self::SUMMARY_SHORT);
        return ($length >= self::SUMMARY_NONE && $length <= self::SUMMARY_FULL) ? $length : self::SUMMARY_SHORT;
    }

    /**
     * Get the HTML for a course summary in a course list.
     *
     * Short and medium summaries are cut off on screen after a few lines, with a "Show more" button
     * (theme_gcweb/card_summary). Screen readers always get the whole summary.
     *
     * @param array $courseinfo Course information, with 'coursesummary' and 'coursename'.
     * @param string $classes CSS classes for the summary container.
     * @param bool $canshorten False to always show the whole summary.
     * @return string HTML.
     */
    protected function summary_html(array $courseinfo, string $classes, bool $canshorten = true): string {
        $length = $this->summary_length();
        if (!$canshorten || $length == self::SUMMARY_FULL || $courseinfo['coursesummary'] === '') {
            return html_writer::div($courseinfo['coursesummary'], $classes);
        }
        if (!$this->cardsummaryjs) {
            $this->page->requires->js_call_amd('theme_gcweb/card_summary', 'init');
            $this->cardsummaryjs = true;
        }
        $size = $length == self::SUMMARY_MEDIUM ? 'medium' : 'short';
        return html_writer::div($courseinfo['coursesummary'], $classes . ' gcweb-cardsummary-' . $size, [
            'data-region' => 'gcweb-cardsummary',
            'data-coursename' => $courseinfo['coursename'],
        ]);
    }

    /**
     * Get the HTML list of course contacts.
     *
     * @param core_course_list_element $course The course.
     * @return string HTML list of contacts.
     */
    private function getcontacts($course) {
        $content = '';
        if ($course->has_course_contacts()) {
            $content .= html_writer::start_tag('ul', ['class' => 'teacherscourseview list-unstyled m-0 p-0']);
            foreach ($course->get_course_contacts() as $userid => $coursecontact) {
                $name = $coursecontact['rolename'] . ': ' . $coursecontact['username'];
                $content .= html_writer::tag('li', $name);
            }
            $content .= html_writer::end_tag('ul');
        }
        return $content;
    }

    /**
     * Get the formatted link to a course's category.
     *
     * @param core_course_list_element $course The course.
     * @return string HTML link or empty string.
     */
    private function getcatcontent($course) {
        // Display course category.
        if ($cat = core_course_category::get($course->category, IGNORE_MISSING)) {
            $catcontent = html_writer::link(
                new moodle_url('/course/index.php', ['categoryid' => $cat->id]),
                $cat->get_formatted_name(),
                ['class' => $cat->visible ? '' : 'dimmed']
            );
        } else {
            $catcontent = '';
        }
        return $catcontent;
    }

    /**
     * Get the HTML for a course's enrolment icons.
     *
     * @param core_course_list_element $course The course.
     * @return string HTML span of icons or empty string.
     */
    private function getpixicons($course) {
        $pixicons = '';
        if ($icons = enrol_get_course_info_icons($course)) {
            // Print enrolment icons.
            foreach ($icons as $pixicon) {
                $pixicons .= $this->render($pixicon);
            }
            if (!empty($pixicons)) {
                $pixicons = html_writer::start_tag('span', ['class' => 'enrolmenticons']) . $pixicons;
                $pixicons .= html_writer::end_tag('span');
            }
        }
        return $pixicons;
    }

    /**
     * Get the HTML for a course's custom fields.
     *
     * @param core_course_list_element $course The course.
     * @return string HTML container or empty string.
     */
    private function getcustomfieldcontent($course) {
        // Display custom fields.
        $customfieldcontent = '';
        if ($course->has_custom_fields()) {
            $handler = \core_course\customfield\course_handler::create();
            if (!empty($customfields = $handler->display_custom_fields_data($course->get_custom_fields()))) {
                $customfieldcontent = \html_writer::tag('div', $customfields, ['class' => 'customfields-container']);
            }
        }
        return $customfieldcontent;
    }

    /**
     * Get the learner's completion percentage for a course.
     *
     * @param stdClass $course The course record.
     * @param string $systemcontext The page body ID.
     * @return int|string Completion percentage, or -1 if disabled.
     */
    private function getprogress($course, $systemcontext) {
        // Course completion progress bar.
        $comppercent = -1; // Negative value means disabled.
        if (!empty($course->enablecompletion) && isloggedin() && $systemcontext == 'page-site-index') {
            $comppc = \core_completion\progress::get_course_progress_percentage($course);
            if (!empty($comppc)) {
                $comppercent = number_format($comppc, 0);
            }
        }
        return $comppercent;
    }

    /**
     * Get the URL of the course image, or a generated placeholder image.
     *
     * @param stdClass|core_course_list_element $course The course.
     * @return string|moodle_url Image URL.
     */
    private function getimgurl($course) {
        // Load image from course image. If none, generate a course image based on the course ID.
        $imgurl = '';
        if ($course instanceof stdClass) {
            $course = new \core_course_list_element($course);
        }
        $coursefiles = $course->get_course_overviewfiles();
        foreach ($coursefiles as $file) {
            if ($file->is_valid_image()) {
                $imgurl = moodle_url::make_pluginfile_url(
                    $file->get_contextid(),
                    $file->get_component(),
                    $file->get_filearea(),
                    null,
                    $file->get_filepath(),
                    $file->get_filename()
                );
            }
        }
        if (empty($imgurl)) {
            $imgurl = $this->output->get_generated_image_for_id($course->id);
        }
        return $imgurl;
    }

    /**
     * Keep only courses that have the given tag, loading tags for all listed courses in one query.
     *
     * @param array $courses Course records or core_course_list_element objects.
     * @param string $tag Tag name to match (case-insensitive).
     * @return array Filtered courses.
     */
    protected function filter_by_tag(array $courses, string $tag): array {
        if (empty($courses) || empty($tag)) {
            return $courses;
        }
        $target = strtolower($tag);
        $ids = array_map(fn($course) => $course->id, $courses);
        $itemtags = \core_tag_tag::get_items_tags('core', 'course', $ids);
        return array_filter($courses, function ($course) use ($target, $itemtags): bool {
            foreach ($itemtags[$course->id] ?? [] as $coursetag) {
                if (strtolower($coursetag->get_display_name()) === $target) {
                    return true;
                }
            }
            return false;
        });
    }

    /**
     * Render the list of available courses using the configured GCWeb layout.
     *
     * @param int $categoryid Category ID.
     * @param array|null $courses List of courses to display.
     * @param int|null $totalcount Total number of courses.
     * @return string HTML output.
     */
    public function view_available_courses($categoryid = 0, $courses = null, $totalcount = null) {
        if (count($courses) == 0) {
            return '';
        }

        global $DB, $USER;

        // Note: If you modify the list of layouts, you must change the language file, settings/general.php,
        // scss/gcweb/_cards.scss, scss/gcweb/_course-list-legacy.scss and classes/output/course_renderer.php.
        $courselistlayout = optional_param('layout', $this->page->theme->settings->courselistlayout, PARAM_INT);

        $context = context_system::instance();
        $systemcontext = $this->page->bodyid;

        $content = '';
        // The style sheet fits as many cards in a row as there is room for.
        $grid = 'clayout' . $courselistlayout;

        switch ($courselistlayout) {
            case -3: // Expandable list (name/details).
                $header = '<div class="container-fluid"><ul class="list-unstyled' . ' clayout' . $courselistlayout . '">';
                $footer = '</ul></div>';
                break;
            case -2: // Table list.
                $header = '<div class="container-fluid' . ' clayout' . $courselistlayout . '">';
                $header .= '<div class="table-responsive">';
                $header .= '<table class="table table-sm table-hover">';
                $header .= '<thead><tr>';
                $header .= '<th scope="col" style="width:30%">' . get_string('course') . '</th>';
                if (!empty($this->page->theme->settings->cardcategory)) {
                    $header .= '<th scope="col" style="width:15%">' . get_string('category') . '</th>';
                }
                if (!empty($this->page->theme->settings->cardcustomfields)) {
                    $header .= '<th scope="col" style="width:20%">' . get_string('moreinfo') . '</th>';
                }
                if ($this->summary_length() != self::SUMMARY_NONE) {
                    $header .= '<th scope="col" style="width:35%">' . get_string('summary') . '</th>';
                }
                if (!empty($this->page->theme->settings->cardcontacts)) {
                    $header .= '<th scope="col" style="width:25%">' . get_string('contacts', 'message') . '</th>';
                }
                $header .= '</tr></thead><tbody>';
                $footer = '</tbody></table>';
                break;
            case -1: // Masonry.
                $header = '<div id="category-course-list">';
                $header .= '<div class="container-fluid mt-2">';
                $header .= '<div class="card-columns">';
                $footer = '</div>';
                $footer .= '</div>';
                $footer .= '</div>';
                break;
            default: // All others.
                $header = '<div class="container-fluid mt-2">';
                $header .= '<div class="row g-4 gcweb-course-grid">';
                $footer = '</div>';
                $footer .= '</div>';
                break;
        }

        // Load completion flags in one query when the progress bar can be shown, so reusing
        // core_course_list_element objects does not trigger per-course DB reads for enablecompletion.
        $completioncourses = [];
        if (isloggedin() && $systemcontext == 'page-site-index') {
            $acourseids = array_map(fn($course) => $course->id, $courses);
            $completioncourses = $DB->get_records_list('course', 'id', $acourseids, '', 'id, enablecompletion, cacherev');
        }

        foreach ($courses as $course) {
            if (!($course instanceof core_course_list_element)) {
                $course = new core_course_list_element($course);
            }

            $context = context_course::instance($course->id);

            // Learner's progress bar.
            $completioncourse = $completioncourses[$course->id] ?? null;
            if ($completioncourse !== null && ($progress = $this->getprogress($completioncourse, $systemcontext)) > -1) {
                $courseinfo['progressbar'] = '<meter value="' . $progress . '" min="0" max="100">'
                    . $progress . '%</meter> <span class="small">' . $progress . '%&nbsp;'
                    . get_string('completed', 'completion') . '</span> ';
            } else {
                $progress = -1;
                $courseinfo['progressbar'] = '';
            }

            // Course summary.
            if ($this->summary_length() != self::SUMMARY_NONE) {
                $coursesummary = file_rewrite_pluginfile_urls(
                    $course->summary,
                    'pluginfile.php',
                    $context->id,
                    'course',
                    'summary',
                    null
                );
                // Cleaned like core's course lists: teachers write course summaries.
                $courseinfo['coursesummary'] = format_text(
                    $coursesummary,
                    $course->summaryformat,
                    ['context' => $context],
                    $course->id
                );
            } else {
                $courseinfo['coursesummary'] = '';
            }

            // Course custom fields.
            if (!empty($this->page->theme->settings->cardcustomfields)) {
                $courseinfo['cardcustomfields'] = $this->getcustomfieldcontent($course);
            } else {
                $courseinfo['cardcustomfields'] = '';
            }

            // Course contacts (e.g. list of teachers).
            if (!empty($this->page->theme->settings->cardcontacts)) {
                $courseinfo['cardcontacts'] = $this->getcontacts($course);
            } else {
                $courseinfo['cardcontacts'] = '';
            }

            // Course category.
            if (!empty($this->page->theme->settings->cardcategory)) {
                $courseinfo['cardcat'] = $this->getcatcontent($course);
                $courseinfo['cardcategory'] = get_string('category') . ' : ' . $courseinfo['cardcat'];
            } else {
                $courseinfo['cardcategory'] = '';
            }

            // Button icons and text for screen readers.
            if (is_enrolled(context_course::instance($course->id), $USER->id, '', true)) {
                if ($progress == 100) {
                    $courseinfo['caption'] = get_string('coursereview', 'theme_gcweb');
                    $courseinfo['playicon'] = 'fa-graduation-cap';
                } else if ($progress > 0) {
                    $courseinfo['caption'] = get_string('coursecontinue', 'theme_gcweb');
                    $courseinfo['playicon'] = 'fa-book';
                } else {
                    $courseinfo['caption'] = get_string('courseenter', 'theme_gcweb');
                    $courseinfo['playicon'] = 'fa-play-circle';
                }
            } else {
                $courseinfo['caption'] = get_string('courseinfo', 'theme_gcweb');
                $courseinfo['playicon'] = 'fa-info-circle';
            }

            // Course button (e.g. Enrol, More info).
            $courseinfo['coursetitle'] = format_string($course->fullname, false, ['context' => $context]);
            $courseinfo['coursename'] = strip_tags(format_string(
                $course->fullname,
                true,
                ['context' => $context, 'escape' => false]
            ));
            if (empty($this->page->theme->settings->cardbutton)) {
                $courseinfo['coursetitle'] = '<span class="visually-hidden">' . $courseinfo['caption']
                    . '</span>' . $courseinfo['coursetitle'];
            }

            // URL of the course or course info if not enrolled.
            $courseinfo['courseurl'] = new moodle_url('/course/view.php', ['id' => $course->id]);

            // Course image.
            $courseinfo['courseimage'] = $this->getimgurl($course);

            if ($courselistlayout > 0) {
                $content .= '<div class="col ' . $grid . '">';
                $extraclasses = 'card zshadow h-100' . ($courselistlayout == 4 ? ' text-center' : '');
                $content .= '<div class="' . $extraclasses . ' ' . ($course->visible ? 'coursevisible' : 'coursedimmed') . '">';
            }

            $courseinfo['pixicons'] = $this->getpixicons($course);

            $courseinfo['cardheader'] = empty($this->page->theme->settings->cardheader)
                ? 0 : $this->page->theme->settings->cardheader;
            $courseinfo['cardfooter'] = empty($this->page->theme->settings->cardfooter)
                ? 0 : $this->page->theme->settings->cardfooter;

            $courseinfo['course'] = $course;

            $extras = '';
            switch ($courselistlayout) {
                case -3: // Twister Expandable list (name/details).
                    $content .= html_writer::start_tag('li', ['class' => $course->visible ? 'coursevisible' : 'coursedimmed']);
                    $tmp['title'] = $courseinfo['coursetitle'];
                    $courseinfo['coursetitle'] = '';
                    $tmp['icon'] = $courseinfo['pixicons'];
                    $courseinfo['pixicons'] = '';
                    $courseinfo['cardheader'] = 0;
                    $extras = $this->coursecard($courseinfo, 1, true);
                    $courseinfo['pixicons'] = $tmp['icon'];
                    $courseinfo['coursetitle'] = $tmp['title'];
                    if (!empty($extras)) {
                        $content .= '<details>';
                        $content .= '<summary>';
                        $content .= '<h3 class="h4">' . $courseinfo['coursetitle'] . $courseinfo['pixicons'] . '</h3>';
                        $content .= '<a href="' . $courseinfo['courseurl'] . '" class="btn '
                            . $this->page->theme->settings->cardbutton . ' float-end"><span class="fa '
                            . $courseinfo['playicon'] . '" aria-hidden="true"></span> '
                            . $courseinfo['caption'] . '</a>';
                        $content .= '</summary>';
                        $content .= $extras;
                        $content .= '</details>';
                    } else {
                        $content .= '<a href="' . $courseinfo['courseurl'] . '"><span class="fa '
                            . $courseinfo['playicon'] . '" aria-hidden="true"></span> '
                            . $courseinfo['caption'] . ': ' . $courseinfo['coursetitle'] . '</a>'
                            . $courseinfo['pixicons'];
                    }
                    $content .= html_writer::end_tag('li');
                    break;

                case -2: // Table list.
                    if (!empty($this->page->theme->settings->cardcategory)) {
                        $extras .= '<td>' . $courseinfo['cardcat'] . '</td>';
                    }
                    if (!empty($this->page->theme->settings->cardcustomfields)) {
                        $extras .= '<td>' . $courseinfo['cardcustomfields'] . '</td>';
                    }
                    if ($this->summary_length() != self::SUMMARY_NONE) {
                        $extras .= '<td>' . $this->summary_html($courseinfo, 'cardsummary') . '</td>';
                    }
                    if (!empty($this->page->theme->settings->cardcontacts)) {
                        $extras .= '<td>' . $courseinfo['cardcontacts'] . '</td>';
                    }
                    $content .= html_writer::start_tag('tr', ['class' => $course->visible ? 'coursevisible' : 'coursedimmed']);
                    $content .= '<td><a href="' . $courseinfo['courseurl'] . '">'
                        . $courseinfo['coursetitle'] . $this->getpixicons($course) . '</a></td>';
                    $content .= $extras;
                    $content .= html_writer::end_tag('tr');
                    break;

                case -1: // Masonry Cards.
                    $content .= '<div class="card zshadow ' . $grid . '">';
                    $content .= $this->coursecard($courseinfo, $courselistlayout);
                    $content .= '</div>';
                    break;

                case 1: // Card.
                case 4: // Skinny Banner.
                case 5: // Arrow to the left of course name.
                    // Differences will be handled in coursecard() function.
                    $content .= $this->coursecard($courseinfo, $courselistlayout);
                    break;

                case 2: // Overlay (bottom).
                case 3: // Overlay (top).
                    // The only difference is some CSS.
                    if (!empty($this->page->theme->settings->cardcategory)) {
                        $extras .= '<div class="card-text small text-white">' . $courseinfo['cardcategory'] . '</div>';
                    }
                    if (!empty($this->page->theme->settings->cardcustomfields) && !empty($courseinfo['cardcustomfields'])) {
                        $extras .= empty($extras) ? '' : ' ';
                        $extras .= '<div class="card-text small text-white">' . $courseinfo['cardcustomfields'] . '</div>';
                    }
                    if (!empty($this->page->theme->settings->cardcontacts)) {
                        $extras .= '<div class="card-text small text-white">' . $courseinfo['cardcontacts'] . '</div>';
                    }

                    if (!empty($this->page->theme->settings->cardimage)) {
                        $content .= '<a href="' . $courseinfo['courseurl'] . '"  aria-hidden="true" tabindex="-1">'
                            . '<div class="card-img" style="background-image: url('
                            . $courseinfo['courseimage'] . ');"></div></a>';
                        $content .= '<div class="card-img-overlay card-bg">';
                    } else {
                        $content .= '<div class="p-3 bg-dark text-white h-100">';
                    }

                    if (empty($this->page->theme->settings->cardbutton)) {
                        $content .= '<h3 class="card-title h4 text-white"><a href="' . $courseinfo['courseurl']
                            . '" class="text-white">' . $courseinfo['coursetitle'] . '</a>'
                            . $courseinfo['pixicons'] . '</h3>';
                    } else {
                        $content .= '<h3 class="card-title h4 text-white">'
                            . $courseinfo['coursetitle'] . $courseinfo['pixicons'] . '</h3>';
                        $content .= '<a href="' . $courseinfo['courseurl'] . '" class="btn '
                            . $this->page->theme->settings->cardbutton . ' float-end"><span class="fa '
                            . $courseinfo['playicon'] . ' pe-2" aria-hidden="true"></span> '
                            . $courseinfo['caption'] . ' <span class="visually-hidden">: '
                            . $courseinfo['coursetitle'] . '</span></a>';
                    }
                    $content .= $extras;
                    $content .= '</div>';
                    break;

                default:
                    return "Invalid layout ($courselistlayout)";
                    break;
            }
            if ($courselistlayout > 0) {
                $content .= '</div>';
                $content .= '</div>';
            }
        }
        return $header . $content . $footer;
    }

    /**
     * Check whether the course's category and all parent categories are visible.
     *
     * @param stdClass|core_course_list_element $course The course.
     * @return bool True if the category path is visible.
     */
    public function isvisiblecat($course) {
        global $DB;
        static $coursecategories;
        // Admin can always see all categories.
        if (is_siteadmin()) {
            return true;
        }

        // Cache complete list of categories, their ID, path and visibility.
        if (!isset($coursecategories)) {
            $coursecategories = $DB->get_records('course_categories', [], '', 'id, path, visible');
        }

        // Check if any of the parent coursecategories are not visible.
        $categories = array_reverse(explode('/', $coursecategories[$course->category]->path));
        foreach ($categories as $c) {
            // Check if the coursecategory is not visible.
            if (!empty($c) && empty($coursecategories[$c]->visible)) {
                // Category is not visible. Check if we can see hidden categories.
                if (
                    !has_capability('moodle/category:viewhiddencategories', context_coursecat::instance($c))
                        && !has_capability('moodle/category:viewhiddencategories', context_system::instance())
                ) {
                    // User does not have ability to view hidden categories.
                    return false;
                }
            }
        }
        // You passed the tests! Category and all parents are visible to you.
        return true;
    }

    /**
     * Removes courses whose forced language is not the current language.
     *
     * Course lists from the course category API don't include the course language, so it is read for all the
     * listed courses in one query. Only the first two letters are compared, so "fr_ca" matches "fr".
     *
     * @param array $courses Course records or core_course_list_element objects.
     * @return array The courses that have no forced language or are in the current language.
     */
    protected function filter_by_language(array $courses): array {
        global $DB;

        if (empty($courses)) {
            return $courses;
        }
        $lang = strtolower(substr(current_language(), 0, 2));
        $ids = array_map(fn($course) => $course->id, $courses);
        $langs = $DB->get_records_list('course', 'id', $ids, '', 'id, lang');
        return array_filter($courses, function ($course) use ($lang, $langs): bool {
            $courselang = strtolower(substr($langs[$course->id]->lang ?? '', 0, 2));
            return $course->id == SITEID || $courselang === '' || $courselang === $lang;
        });
    }

    /**
     * Render a list of courses in a category.
     *
     * Delegates to coursecat_courses_ml() so search_courses() can pass $totalcount by reference.
     *
     * @param coursecat_helper $chelper Display options.
     * @param array $courses Courses to display.
     * @param int|null $totalcount Total course count.
     * @return string HTML output.
     */
    protected function coursecat_courses(coursecat_helper $chelper, $courses, $totalcount = null) {
        return $this->coursecat_courses_ml($chelper, $courses, $totalcount);
    }

    /**
     * Filter and render a list of courses, updating $totalcount by reference when filtered.
     *
     * @param coursecat_helper $chelper Display options.
     * @param array $courses Courses to display.
     * @param int|null $totalcount Total course count (updated by reference).
     * @return string HTML output.
     */
    protected function coursecat_courses_ml(coursecat_helper $chelper, $courses, &$totalcount = null) {

        // Only applicable to Front page.
        $recount = false;
        $filtertag = $this->page->theme->settings->filtercoursesbytag;
        if ($this->page->bodyid == 'page-site-index' && !empty($filtertag)) {
            $filtered = $this->filter_by_tag($courses, $filtertag);
            if (count($filtered) != count($courses)) {
                $courses = $filtered;
                $recount = true;
            }
        }

        // Remove courses that are not in a visible category path.
        foreach ($courses as $key => $course) {
            if (!$this->isvisiblecat($course)) {
                unset($courses[$key]);
                $recount = true;
            }
        }

        // Applicable to all course listings.
        if (!empty($this->page->theme->settings->filtercoursesbylang)) {
            $filtered = $this->filter_by_language($courses);
            if (count($filtered) != count($courses)) {
                $courses = $filtered;
                $recount = true;
            }
        }

        // Update the total count if necessary.
        if ($recount) {
            $totalcount = count($courses);
        }

        // Default Moodle course display.
        $courselistlayout = optional_param('layout', $this->page->theme->settings->courselistlayout, PARAM_INT);
        if (empty($courselistlayout)) {
            // The courselistlayout = 0.
            $content = parent::coursecat_courses($chelper, $courses, $totalcount);
            return $content;
        }

        global $CFG;
        if ($totalcount === null) {
            $totalcount = count($courses);
        }
        if (!$totalcount) {
            // Courses count is cached during courses retrieval.
            return '';
        }

        if ($chelper->get_show_courses() == self::COURSECAT_SHOW_COURSES_AUTO) {
            // In 'auto' course display mode we analyse if number of courses is more or less than $CFG->courseswithsummarieslimit.
            if ($totalcount <= $CFG->courseswithsummarieslimit) {
                $chelper->set_show_courses(self::COURSECAT_SHOW_COURSES_EXPANDED);
            } else {
                $chelper->set_show_courses(self::COURSECAT_SHOW_COURSES_COLLAPSED);
            }
        }

        // Prepare content of paging bar if it is needed.
        $paginationurl = $chelper->get_courses_display_option('paginationurl');
        $paginationallowall = $chelper->get_courses_display_option('paginationallowall');
        if ($totalcount > count($courses)) {
            // There are more results that can fit on one page.
            if ($paginationurl) {
                // The option paginationurl was specified, display pagingbar.
                $perpage = $chelper->get_courses_display_option('limit', $CFG->coursesperpage);
                $page = $chelper->get_courses_display_option('offset') / $perpage;
                $pagingbar = $this->paging_bar(
                    $totalcount,
                    $page,
                    $perpage,
                    $paginationurl->out(false, ['perpage' => $perpage])
                );
                if ($paginationallowall) {
                    $pagingbar .= html_writer::tag('div', html_writer::link(
                        $paginationurl->out(false, ['perpage' => 'all']),
                        get_string('showall', '', $totalcount)
                    ), ['class' => 'paging paging-showall']);
                }
            } else if ($viewmoreurl = $chelper->get_courses_display_option('viewmoreurl')) {
                // The option for 'View more' link was specified, display more link.
                $viewmoretext = $chelper->get_courses_display_option('viewmoretext', new lang_string('viewmore'));
                $morelink = html_writer::tag(
                    'div',
                    html_writer::link($viewmoreurl, $viewmoretext),
                    ['class' => 'paging paging-morelink']
                );
            }
        } else if (($totalcount > $CFG->coursesperpage) && $paginationurl && $paginationallowall) {
            // There are more than one page of results and we are in 'view all' mode, suggest to go back to paginated view mode.
            $pagingbar = html_writer::tag('div', html_writer::link(
                $paginationurl->out(false, ['perpage' => $CFG->coursesperpage]),
                get_string('showperpage', '', $CFG->coursesperpage)
            ), ['class' => 'paging paging-showperpage']);
        }

        // Display list of courses.
        $attributes = $chelper->get_and_erase_attributes('courses');
        $content = html_writer::start_tag('div', $attributes);

        if (!empty($pagingbar)) {
            $content .= $pagingbar;
        }
        $categoryid = optional_param('categoryid', 0, PARAM_INT);

        $content .= $this->view_available_courses($categoryid, $courses, $totalcount);
        if (!empty($pagingbar)) {
            $content .= $pagingbar;
        }
        if (!empty($morelink)) {
            $content .= $morelink;
        }

        $content .= html_writer::end_tag('div'); // End .courses.
        $content .= '<div class="clearfix"></div>';
        return $content;
    }

    /**
     * Returns HTML to display a tree of subcategories and courses in the given category
     *
     * @param coursecat_helper $chelper various display options
     * @param core_course_category $coursecat top category (this category's name and description will NOT be added to the tree)
     * @return string
     */
    protected function xcoursecat_tree(coursecat_helper $chelper, $coursecat) {
        // Reset the category expanded flag for this course category tree first.
        $this->categoryexpandedonload = false;
        $categorycontent = $this->coursecat_category_content($chelper, $coursecat, 0);
        if (empty($categorycontent)) {
            return '';
        }

        // Start content generation.
        $content = '';
        $attributes = $chelper->get_and_erase_attributes('course_category_tree clearfix');

        $content .= html_writer::start_tag('div', $attributes);

        if ($coursecat->get_children_count()) {
            $classes = [
                'collapseexpand',
            ];

            // Check if the category content contains subcategories with children's content loaded.
            if ($this->categoryexpandedonload) {
                $classes[] = 'collapse-all';
                $linkname = get_string('collapseall');
            } else {
                $linkname = get_string('expandall');
            }

            // Only show the collapse/expand if there are children to expand.
            $content .= html_writer::start_tag('div', ['class' => 'collapsible-actions']);
            $content .= html_writer::link('#', $linkname, ['class' => implode(' ', $classes)]);
            $content .= html_writer::end_tag('div');
            $this->page->requires->strings_for_js(['collapseall', 'expandall'], 'moodle');
        }

        $content .= html_writer::tag('div', $categorycontent, ['class' => 'content']);

        $content .= html_writer::end_tag('div'); // End .course_category_tree.

        return $content;
    }

    /**
     * Renders html to display search result page
     *
     * @param array $searchcriteria may contain elements: search, blocklist, modulelist, tagid
     * @return string
     */
    public function search_courses($searchcriteria) {
        global $CFG;
        $content = '';
        if (!empty($searchcriteria)) {
            // Print search results.

            $displayoptions = ['sort' => ['displayname' => 1]];
            // Take the current page and number of results per page from query.
            $perpage = optional_param('perpage', 0, PARAM_RAW);
            if ($perpage !== 'all') {
                $displayoptions['limit'] = ((int)$perpage <= 0) ? $CFG->coursesperpage : (int)$perpage;
                $page = optional_param('page', 0, PARAM_INT);
                $displayoptions['offset'] = $displayoptions['limit'] * $page;
            }
            // Options 'paginationurl' and 'paginationallowall' are only used in method coursecat_courses().
            $displayoptions['paginationurl'] = new moodle_url('/course/search.php', $searchcriteria);
            $displayoptions['paginationallowall'] = true; // Allow adding link 'View all'.

            $class = 'course-search-result';
            foreach ($searchcriteria as $key => $value) {
                if (!empty($value)) {
                    $class .= 'course-search-result-' . $key;
                }
            }
            $chelper = new coursecat_helper();
            $chelper->set_show_courses(self::COURSECAT_SHOW_COURSES_EXPANDED_WITH_CAT)
                ->set_courses_display_options($displayoptions)
                ->set_search_criteria($searchcriteria)
                ->set_attributes(['class' => $class]);

            $courses = core_course_category::search_courses($searchcriteria, $chelper->get_courses_display_options());
            $totalcount = core_course_category::search_courses_count($searchcriteria);
            $courseslist = $this->coursecat_courses_ml($chelper, $courses, $totalcount);

            if (!$totalcount) {
                if (!empty($searchcriteria['search'])) {
                    $content .= $this->heading(get_string('nocoursesfound', '', $searchcriteria['search']));
                } else {
                    $content .= $this->heading(get_string('novalidcourses'));
                }
            } else {
                $content .= $this->heading(get_string('searchresults') . ": $totalcount");
                $content .= $courseslist;
            }

            if (!empty($searchcriteria['search'])) {
                // Print search form only if there was a search by search string, otherwise it is confusing.
                $content .= $this->box_start('generalbox mdl-align');
                $content .= $this->course_search_form($searchcriteria['search']);
                $content .= $this->box_end();
            }
        } else {
            // Just print search form.
            $content .= $this->box_start('generalbox mdl-align');
            $content .= $this->course_search_form();
            $content .= $this->box_end();
        }
        return $content;
    }

    /**
     * Render a single course card.
     *
     * @param array $courseinfo Prepared course data.
     * @param int $layout Layout identifier.
     * @param bool $horizontal True for horizontal layout inside an expandable list.
     * @return string HTML output.
     */
    private function coursecard($courseinfo, $layout, bool $horizontal = false) {
        $content = '';

        $cheader = '';
        if ($courseinfo['cardheader']) {
            // If horizontal, put the header to the left instead of above.
            // If Category or course name is desired, put it in the header. Otherwise put them in the card content.
            switch ($courseinfo['cardheader']) {
                case 1: // Category - but not on Category list.
                    if (!empty($this->page->theme->settings->cardcategory) && $this->page->bodyid != 'page-course-index-category') {
                        $cheader = $courseinfo['cardcat'];
                    }
                    break;
                case 2: // Course name.
                        $cheader = '<h3 class="d-inline h4">';
                    if ($layout == 5) {
                        $content .= '<span class="fa fa-arrow-circle-right float-start" aria-hidden="true"></span>';
                    }
                    if (empty($this->page->theme->settings->cardbutton)) {
                        $cheader .= '<a href="' . $courseinfo['courseurl'] . '">' . $courseinfo['coursetitle'] . '</a>';
                    } else {
                        $cheader .= $courseinfo['coursetitle'];
                    }
                        $cheader .= '</h3>';
                    break;
                default: // Don't do anything.
            }
        }

        // Card footer.
        // We do this before the body so that we can know what is left for the body.
        $cfooter = '';
        if ($courseinfo['cardfooter']) {
            // If Category or course name is desired, put it in the footer. Otherwise put them in the card content.
            switch ($courseinfo['cardfooter']) {
                case 1: // Button.
                    if (!empty($this->page->theme->settings->cardbutton)) {
                        $cfooter = '<a href="' . $courseinfo['courseurl'] . '" class="btn '
                            . $this->page->theme->settings->cardbutton
                            . (!$horizontal ? ' w-100 m-0' : ' mt-3') . '"><span class="fa '
                            . $courseinfo['playicon'] . ' pe-2" aria-hidden="true"></span> '
                            . $courseinfo['caption'] . ' <span class="visually-hidden">: '
                            . $courseinfo['coursetitle'] . '</span></a>';
                    }
                    break;
                case 2: // Custom course fields.
                    if (!empty($this->page->theme->settings->cardcustomfields) && !empty($courseinfo['cardcustomfields'])) {
                        $cfooter = $courseinfo['cardcustomfields'];
                    }
                    break;
                case 3: // Contacts.
                    if (!empty($this->page->theme->settings->cardcontacts) && !empty($courseinfo['cardcontacts'])) {
                        $cfooter = '<span class="small">' . $courseinfo['cardcontacts'] . '</span>';
                    }
                    break;
                case 4: // Progress bar.
                        $cfooter = $courseinfo['progressbar'];
                    break;
                case 5: // Progress bar/Button combo.
                    if (!empty($this->page->theme->settings->cardbutton)) {
                        $cfooter = '<a href="' . $courseinfo['courseurl'] . '" class="btn '
                            . $this->page->theme->settings->cardbutton . ' float-end"><span class="fa '
                            . $courseinfo['playicon'] . ' pe-2" aria-hidden="true"></span> '
                            . $courseinfo['caption'] . ' <span class="visually-hidden">: '
                            . $courseinfo['coursetitle'] . '</span></a>';
                    }
                        $cfooter .= '<p class="cardprogressbar">' . $courseinfo['progressbar'] . '</p>';
                    break;
                default: // Don't do anything.
            }
            if (!empty($cfooter)) {
                // If horizontal, the footer goes at the end of the right column instead of below the card.
                $footeralign = !$horizontal && $courseinfo['cardfooter'] != 5 ? 'text-center' : '';
                $cfooter = '<div class="card-footer ' . $footeralign . '">' . $cfooter . '</div>';
            }
        }

        // Card header.
        // If horizontal, put the header to the left instead of above.
        if ($horizontal) {
            // Start of left column.
            $content .= '<div class="col-lg-12 col-xl-4">';
        }
        if (!empty($cheader)) {
            // Header.
            $content .= '<div class="card-header ' . (!$horizontal ? 'text-center' : '') . '">' . $cheader . '</div>';
        }

        // Course image.
        if (!empty($this->page->theme->settings->cardimage)) {
            if ($layout == 4) {
                if (!empty($this->page->theme->settings->cardimage)) {
                    $content .= '<a href="' . $courseinfo['courseurl'] . '"  aria-hidden="true" tabindex="-1">'
                        . '<div class="card-icon-wrap" style="background-image: url('
                        . $courseinfo['courseimage'] . ');"></a>';
                } else {
                    $content .= '<a href="' . $courseinfo['courseurl'] . '" class="card-action d-block">';
                    $content .= '<div class="card-icon-wrap">';
                }
                $content .= '<div class="card-icon">';
                $content .= '<span class="fa-stack fa-1x">';
                $content .= '<span class="fa fa-circle-thin fa-stack-2x bg-primary" aria-hidden="true"></span>';
                $content .= '<span class="fa ' . $courseinfo['playicon'] . ' fa-stack-2x fa-inverse" aria-hidden="true"></span>';
                $content .= '</span>';
                $content .= '</div>';
                $content .= '</div>';
            } else {
                $content .= '<a href="' . $courseinfo['courseurl'] . '"  aria-hidden="true" tabindex="-1">'
                    . '<div class="card-img" style="background-image: url('
                    . $courseinfo['courseimage'] . ');"></div></a>';
            }
        }

        // End of left column and start of right column - if horizontal.
        if ($horizontal) {
            $content .= '</div>';
            $content .= '<div class="col-lg-12 col-xl-8">';
        }

        // Card body.
        $content .= '<div class="card-body">';
        // If we did not used the course name in the header, add it to the card body.
        // Also, if we will be displaying a button, don't make the heading a link.
        if ($courseinfo['cardheader'] != 2 && !empty($courseinfo['coursetitle'])) {
            $content .= '<h3 class="d-inline h4">';
            if ($layout == 5) {
                $content .= '<span class="fa fa-arrow-circle-right fa-lg" aria-hidden="true"></span> ';
            }
            if (!empty($this->page->theme->settings->cardbutton)) {
                $content .= $courseinfo['coursetitle'];
            } else {
                $content .= '<a href="' . $courseinfo['courseurl'] . '">' . $courseinfo['coursetitle'] . '</a>';
            }
            $content .= '</h3>';
            $content .= $courseinfo['pixicons'];
            $content .= '<hr>';
        } else {
            $content .= $courseinfo['pixicons'];
        }

        $content .= '<div class="card-content">';

        if (!empty($courseinfo['cardcategory'] && $this->page->bodyid != 'page-course-index-category')) {
            $content .= '<div class="card-text small cardcategory">' . $courseinfo['cardcategory'] . '</div>';
        }

        if ($this->summary_length() != self::SUMMARY_NONE) {
            // Not shortened in the Expandable list, where the whole card is already collapsible.
            $content .= $this->summary_html($courseinfo, 'card-text cardsummary', !$horizontal);
        }

        if (!empty($courseinfo['cardcontacts'])) {
            $content .= '<div class="card-text small cardcontacts">' . $courseinfo['cardcontacts'] . '</div>';
        }

        if (!empty($courseinfo['cardcustomfields'])) {
            $content .= '<div class="card-text small cardcustomfields">' . $courseinfo['cardcustomfields'] . '</div>';
        }

        if (!empty($this->page->theme->settings->cardbutton)) {
            $content .= '<a href="' . $courseinfo['courseurl'] . '" class="btn '
                . $this->page->theme->settings->cardbutton . ' float-end"><span class="fa '
                . $courseinfo['playicon'] . ' pe-2" aria-hidden="true"></span> '
                . $courseinfo['caption'] . ' <span class="visually-hidden">: '
                . $courseinfo['coursetitle'] . '</span></a>';
        }

        if (!empty($courseinfo['progressbar'])) {
            $content .= '<p class="cardprogressbar">' . $courseinfo['progressbar'] . '</p>';
        }

        if ($horizontal) {
            $content .= $cfooter;
            $content .= '</div>';
            $content .= '</div>';
            $content .= '</div>';
        } else {
            $content .= '</div>';
            $content .= '</div>';
            $content .= $cfooter;
        }
        $content .= '<div class="clearfix"></div>';

        return $content;
    }
}
