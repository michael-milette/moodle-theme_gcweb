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

namespace theme_gcweb\output;

/**
 * Tests for the GCWeb maintenance layout.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(maintenance::class)]
final class maintenance_test extends \advanced_testcase {
    /**
     * English pages get French and French pages get English, preferring Canadian variants.
     *
     * @param string $current Current language.
     * @param string[] $installed Installed languages.
     * @param string|null $expected Expected other language.
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('other_language_provider')]
    public function test_other_language(string $current, array $installed, ?string $expected): void {
        $this->assertSame($expected, maintenance::other_language($current, $installed));
    }

    /**
     * Data for test_other_language.
     *
     * @return array
     */
    public static function other_language_provider(): array {
        return [
            'English to Canadian French' => ['en', ['en', 'fr', 'fr_ca'], 'fr_ca'],
            'English to French' => ['en', ['en', 'fr'], 'fr'],
            'English to other French variant' => ['en', ['en', 'fr_be'], 'fr_be'],
            'Canadian French to English' => ['fr_ca', ['en', 'fr_ca'], 'en'],
            'French to Canadian English' => ['fr', ['en', 'en_ca', 'fr'], 'en_ca'],
            'Other language to French' => ['es', ['en', 'es', 'fr_ca'], 'fr_ca'],
            'French not installed' => ['en', ['en', 'es', 'fra'], null],
        ];
    }

    /**
     * Export the maintenance template data for a page of the given type.
     *
     * @param string $pagetype Page type.
     * @return array
     */
    protected function export(string $pagetype): array {
        global $PAGE;

        $PAGE = new \moodle_page();
        $PAGE->set_course(get_site());
        $PAGE->force_theme('gcweb');
        $PAGE->set_url('/');
        $PAGE->set_pagetype($pagetype);
        $PAGE->set_pagelayout('maintenance');
        $output = $PAGE->get_renderer('core', null, RENDERER_TARGET_GENERAL);

        return (new maintenance($pagetype))->export_for_template($output);
    }

    /**
     * The maintenance layout is the theme's own, not Boost's.
     */
    public function test_uses_gcweb_layout(): void {
        global $CFG;
        $this->resetAfterTest();

        $theme = \theme_config::load('gcweb');
        $this->assertSame(
            realpath($CFG->dirroot . '/theme/gcweb/layout/maintenance.php'),
            realpath($theme->layout_file('maintenance'))
        );
    }

    /**
     * The maintenance message gets a heading and, when installed, the other official language side by side.
     */
    public function test_maintenance_message(): void {
        $this->resetAfterTest();

        $data = $this->export(maintenance::MESSAGE_PAGETYPE);

        $this->assertStringEndsWith('/theme/gcweb/framework', $data['wetboew']);
        $this->assertSame(get_string('maintenancetitle', 'theme_gcweb'), $data['title']);
        $other = maintenance::other_language(
            current_language(),
            array_keys(get_string_manager()->get_list_of_translations())
        );
        $this->assertSame($other !== null, $data['bilingual']);
        if ($other !== null) {
            $this->assertSame(str_replace('_', '-', $other), $data['other']['lang']);
            $this->assertSame(
                get_string_manager()->get_string('sitemaintenance', 'admin', null, $other),
                $data['other']['message']
            );
        }
    }

    /**
     * Upgrade and install pages keep a single column with no added heading.
     */
    public function test_upgrade_page(): void {
        $this->resetAfterTest();

        $data = $this->export('admin-index');

        $this->assertFalse($data['bilingual']);
        $this->assertArrayNotHasKey('title', $data);
        $this->assertStringEndsWith('/theme/gcweb/framework', $data['wetboew']);
    }
}
