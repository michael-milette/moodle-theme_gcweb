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
 * Course renderer tests.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\output;

/**
 * Tests for the theme's course renderer.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(course_renderer::class)]
final class course_renderer_test extends \advanced_testcase {
    /**
     * "Filter courses by language" hides courses forced to another language in the front page course list.
     *
     * @param int $layout Course list layout setting (0 is Moodle's own list).
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('layout_provider')]
    public function test_filter_courses_by_language(int $layout): void {
        global $OUTPUT, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('filtercoursesbylang', 1, 'theme_gcweb');
        set_config('courselistlayout', $layout, 'theme_gcweb');
        $generator = $this->getDataGenerator();
        $generator->create_course(['fullname' => 'English course', 'lang' => 'en']);
        $generator->create_course(['fullname' => 'French course', 'lang' => 'fr']);
        $generator->create_course(['fullname' => 'Any language course', 'lang' => '']);

        $PAGE->set_url('/');
        $PAGE->set_pagelayout('frontpage');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $html = $PAGE->get_renderer('core', 'course')->frontpage_available_courses();

        $this->assertStringContainsString('English course', $html);
        $this->assertStringContainsString('Any language course', $html);
        $this->assertStringNotContainsString('French course', $html);
    }

    /**
     * Moodle's course list and one of the theme's layouts.
     *
     * @return array
     */
    public static function layout_provider(): array {
        return [
            'Moodle list' => [0],
            'Cards' => [1],
        ];
    }

    /**
     * All course list layouts (-3 to 5) render courses, summaries and contacts cleanly.
     *
     * @param int $layout Course list layout setting.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('all_layouts_provider')]
    public function test_all_layouts_render_course_details(int $layout): void {
        global $OUTPUT, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('courselistlayout', $layout, 'theme_gcweb');
        set_config('cardcategory', 1, 'theme_gcweb');
        set_config('cardcontacts', 1, 'theme_gcweb');
        set_config('cardsummary', 1, 'theme_gcweb');

        $generator = $this->getDataGenerator();
        $teacher = $generator->create_user(['firstname' => 'Ada', 'lastname' => 'Lovelace']);
        $course = $generator->create_course([
            'fullname' => 'Preloaded course',
            'summary' => 'Course summary text.',
        ]);
        $generator->enrol_user($teacher->id, $course->id, 'editingteacher');

        $PAGE->set_url('/');
        $PAGE->set_pagelayout('frontpage');
        $PAGE->set_pagetype('site-index');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $html = $PAGE->get_renderer('core', 'course')->frontpage_available_courses();

        $this->assertStringContainsString('Preloaded course', $html);
        $this->assertStringContainsString('Ada Lovelace', $html);
        if (!in_array($layout, [2, 3], true)) {
            $this->assertStringContainsString('Course summary text.', $html);
        }
    }

    /**
     * Every valid course list layout identifier.
     *
     * @return array
     */
    public static function all_layouts_provider(): array {
        return [
            'Expandable list' => [-3],
            'Table' => [-2],
            'Masonry' => [-1],
            'Moodle list' => [0],
            'Cards' => [1],
            'Overlay top' => [2],
            'Overlay bottom' => [3],
            'Skinny image' => [4],
            'Arrow left' => [5],
        ];
    }

    /**
     * "Filter courses by tag" keeps only courses with the matching tag (case-insensitive) on the front page.
     */
    public function test_filter_courses_by_tag(): void {
        global $OUTPUT, $PAGE;

        $this->resetAfterTest();
        $this->setAdminUser();
        set_config('courselistlayout', 1, 'theme_gcweb');
        set_config('filtercoursesbytag', 'Featured', 'theme_gcweb');

        $generator = $this->getDataGenerator();
        $featured = $generator->create_course(['fullname' => 'Featured course']);
        $generator->create_course(['fullname' => 'Regular course']);
        \core_tag_tag::set_item_tags('core', 'course', $featured->id, \context_course::instance($featured->id), ['featured']);

        $PAGE->set_url('/');
        $PAGE->set_pagelayout('frontpage');
        $PAGE->set_pagetype('site-index');
        $PAGE->force_theme('gcweb');
        $OUTPUT = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);
        $html = $PAGE->get_renderer('core', 'course')->frontpage_available_courses();

        $this->assertStringContainsString('Featured course', $html);
        $this->assertStringNotContainsString('Regular course', $html);
    }
}
