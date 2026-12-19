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

use core\output\theme_config;

/**
 * Keeps saved "Raw initial SCSS" and "Raw SCSS" settings from breaking the theme's styles.
 *
 * The theme's styles are compiled together with these settings. If they don't compile (for example
 * SCSS written for Bootstrap 4 in Moodle 3.x), Moodle falls back to theme_boost's precompiled CSS and
 * every GCWeb style is lost. Moodle only checks the syntax when the settings are saved, and settings
 * kept from an older site are never checked.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class raw_scss {
    /** @var string[] The raw SCSS settings. */
    const SETTINGS = ['scsspre', 'scss'];

    /**
     * Turn off the raw SCSS settings that stop the theme from compiling.
     *
     * Each one is kept, as SCSS comments, so an administrator can fix it and turn it back on.
     * Nothing changes if the theme compiles, or if it still doesn't compile without them.
     *
     * @return string[] Names of the settings that were turned off.
     */
    public static function disable_broken(): array {
        $theme = theme_config::load('gcweb');
        if (self::compiles($theme)) {
            return [];
        }

        $used = array_values(array_filter(self::SETTINGS, fn($name) => !empty($theme->settings->$name)));

        // Turn off as little as possible: one setting at a time, then all of them.
        $tries = array_map(fn($name) => [$name], $used);
        if (count($used) > 1) {
            $tries[] = $used;
        }
        foreach ($tries as $off) {
            $settings = clone $theme->settings;
            foreach ($off as $name) {
                $settings->$name = '';
            }
            if (self::compiles($theme, $settings)) {
                foreach ($off as $name) {
                    set_config($name, self::comment_out($theme->settings->$name), 'theme_gcweb');
                }
                return $off;
            }
        }

        // The theme doesn't compile even without them, so they aren't the cause.
        return [];
    }

    /**
     * Whether the theme's SCSS compiles.
     *
     * Follows theme_config::get_css_content_from_scss(), which can't be called from here.
     *
     * @param theme_config $theme The theme.
     * @param \stdClass|null $settings Settings to try instead of the saved ones, or null for the saved ones.
     * @return bool
     */
    public static function compiles(theme_config $theme, ?\stdClass $settings = null): bool {
        $saved = $theme->settings;
        if ($settings !== null) {
            $theme->settings = $settings;
        }
        try {
            [$paths, $scss] = $theme->get_scss_property();
            $compiler = new \core_scss();
            $compiler->prepend_raw_scss($theme->get_pre_scss_code());
            if (is_string($scss)) {
                $compiler->set_file($scss);
            } else {
                $compiler->append_raw_scss($scss($theme));
                $compiler->setImportPaths($paths);
            }
            $compiler->append_raw_scss($theme->get_extra_scss_code());
            $compiler->to_css();
            return true;
        } catch (\Exception $e) {
            return false;
        } finally {
            $theme->settings = $saved;
        }
    }

    /**
     * Turn SCSS into line comments, under a note that explains why.
     *
     * @param string $scss The SCSS.
     * @return string
     */
    public static function comment_out(string $scss): string {
        $lines = preg_split('/\R/', $scss);
        return '// ' . get_string('rawscssdisabled', 'theme_gcweb') . "\n" .
            implode("\n", array_map(fn($line) => '// ' . $line, $lines));
    }
}
