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
 * Course list display settings shared by the Home page, course category pages and the Dashboard.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @author    Ollie Savill
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
final class course_list {
    /** @var string Course image aspect ratio used when the setting is missing or invalid (3:2). */
    public const DEFAULT_ASPECT = '66.6%';

    /**
     * Course image height as a percentage of its width, from the theme setting.
     *
     * @param \stdClass $config The theme settings.
     * @return string For example "66.6%".
     */
    public static function aspect(\stdClass $config): string {
        $aspect = (string) ($config->cardaspect ?? '');
        return preg_match('/^\d{1,3}(\.\d+)?%$/', $aspect) ? $aspect : self::DEFAULT_ASPECT;
    }

    /**
     * CSS custom properties that pass these settings to the theme's style sheet.
     *
     * @param \stdClass $config The theme settings.
     * @return string A style element.
     */
    public static function css_variables(\stdClass $config): string {
        // CSS aspect-ratio is width / height. The setting is the height as a percentage of the width.
        $ratio = '100 / ' . rtrim(self::aspect($config), '%');
        return '<style>:root{--gcweb-card-ratio:' . $ratio . ';}</style>';
    }
}
