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

namespace theme_gcweb;

/**
 * Hook callbacks for the GCWeb theme.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class hook_callbacks {
    /**
     * Use the GCWeb "Page not found" page for Moodle's 404 errors.
     *
     * @param \core\hook\di_configuration $hook
     */
    public static function provide_di_configuration(\core\hook\di_configuration $hook): void {
        $hook->add_definition(
            \core\route\controller\page_not_found_controller::class,
            \DI\get(local\page_not_found_controller::class),
        );
    }

    /**
     * Add the GCWeb attributes to the html tag.
     *
     * Boost's experimental colour modes (theme_boost | enablecolourmodes) put data-bs-theme on the html tag of every
     * theme based on Boost, including GCWeb. GCWeb has no dark colours yet, so a dark mode would mix Moodle's dark
     * colours with GCWeb's light ones and fail colour contrast. This listener runs after Boost's and sets both of
     * Boost's attributes back to light. Boost's script for the "auto" mode reads data-colourmode, so it stays light too.
     *
     * @param \core\hook\output\before_html_attributes $hook
     */
    public static function before_html_attributes(\core\hook\output\before_html_attributes $hook): void {
        if (!self::is_gcweb_page()) {
            return;
        }

        if (array_key_exists('data-bs-theme', $hook->get_attributes())) {
            $hook->add_attribute('data-bs-theme', 'light');
            $hook->add_attribute('data-colourmode', 'light');
        }
    }

    /**
     * Whether the current page uses GCWeb or a theme based on it.
     *
     * Hook callbacks run whatever the theme, so each one that changes the page checks this first.
     *
     * @return bool
     */
    private static function is_gcweb_page(): bool {
        global $PAGE;

        $theme = $PAGE->theme;
        return $theme->name === 'gcweb' || in_array('gcweb', $theme->parents, true);
    }
}
