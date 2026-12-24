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

use core\hook\after_config;
use core\hook\output\before_html_attributes;
use core\hook\output\before_standard_head_html_generation;
use core\output\html_writer;
use theme_boost\colour_mode;
use theme_gcweb\local\url_mode;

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
     * Process optional ?subtheme= and ?colour= URL parameters early, before any page redirects.
     *
     * @param after_config $hook
     */
    public static function after_config(after_config $hook): void {
        url_mode::process_request();
    }
    /**
     * Whether the current page is rendered by GCWeb (or a child theme of GCWeb).
     *
     * @return bool
     */
    protected static function is_gcweb_theme(): bool {
        global $PAGE;

        $theme = $PAGE->theme;
        return $theme->name === 'gcweb' || in_array('gcweb', $theme->parents, true);
    }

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
     * Set GCWeb subtheme attributes and apply per-user URL/cookie colour mode overrides on <html>.
     *
     * Runs at priority 0 (after Boost's listener) so per-user ?colour= overrides take precedence.
     *
     * @param before_html_attributes $hook
     */
    public static function before_html_attributes(before_html_attributes $hook): void {
        if (!self::is_gcweb_theme()) {
            return;
        }

        $hook->add_attribute('data-gcweb-subtheme', url_mode::get_active_subtheme());

        $subthemeoverride = url_mode::get_subtheme_override();
        if ($subthemeoverride !== null) {
            $hook->add_attribute('data-gcweb-subtheme-override', $subthemeoverride);
        }

        $colouroverride = url_mode::get_colour_override();
        if ($colouroverride === null) {
            return;
        }

        if ($colouroverride === url_mode::COLOUR_OFF) {
            // Keep light mode even if Boost's enablecolourmodes is on and its auto-resolver script runs.
            $hook->add_attribute('data-bs-theme', colour_mode::LIGHT);
            $hook->add_attribute('data-colourmode', colour_mode::LIGHT);
            return;
        }

        $hook->add_attribute(
            'data-bs-theme',
            $colouroverride === colour_mode::AUTO ? colour_mode::LIGHT : $colouroverride
        );
        $hook->add_attribute('data-colourmode', $colouroverride);
    }

    /**
     * Resolve ?colour=auto in <head> when Boost's own colour mode setting is disabled in the database.
     *
     * @param before_standard_head_html_generation $hook
     */
    public static function before_standard_head_html_generation(
        before_standard_head_html_generation $hook,
    ): void {
        if (!self::is_gcweb_theme() || defined('BEHAT_SITE_RUNNING')) {
            return;
        }

        // Boost already injects the auto-resolver script whenever enablecolourmodes is enabled.
        if (colour_mode::is_enabled() || url_mode::get_colour_override() !== colour_mode::AUTO) {
            return;
        }

        $config = json_encode([
            'auto' => colour_mode::AUTO,
            'dark' => colour_mode::DARK,
            'light' => colour_mode::LIGHT,
        ]);

        $js = <<<EOF
            (function() {
                var config = {$config};
                var root = document.documentElement;
                var query = window.matchMedia('(prefers-color-scheme: dark)');
                var resolve = function() {
                    var mode = root.getAttribute('data-colourmode');
                    root.setAttribute(
                        'data-bs-theme',
                        mode === config.auto ? (query.matches ? config.dark : config.light) : mode
                    );
                };
                resolve();
                query.addEventListener('change', resolve);
            })();
            EOF;

        $hook->add_html(html_writer::script($js));
    }
}
