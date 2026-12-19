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

use core\context\system as context_system;
use core\output\renderable;
use core\output\renderer_base;
use core\output\templatable;
use core\url;

/**
 * The body of the GCWeb "Page not found" page, in the user's current language.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class page_not_found implements renderable, templatable {
    /**
     * Set up $PAGE for the "Page not found" page. The heading (H1) comes from the page title.
     *
     * When the web server passes on the missing page's address (Apache's ErrorDocument does), the page keeps it.
     * The language link then reloads that address, so the visitor stays where they were and still gets a 404.
     */
    public static function setup_page(): void {
        global $PAGE;

        self::apply_requested_language();

        $title = get_string('pagenotfound', 'theme_gcweb');
        $PAGE->set_pagetype('error');
        $PAGE->set_url(self::requested_url() ?? new url('/error'));
        $PAGE->set_context(context_system::instance());
        $PAGE->set_title($title);
        $PAGE->set_heading($title);
        $PAGE->navbar->add($title);
    }

    /**
     * The address of the missing page, if the web server passed it on.
     *
     * @return url|null
     */
    protected static function requested_url(): ?url {
        global $CFG;

        // Apache sets REDIRECT_STATUS itself when it shows an ErrorDocument; visitors can't set it.
        if (empty($_SERVER['REDIRECT_STATUS']) || empty($_SERVER['REQUEST_URI'])) {
            return null;
        }
        $path = strtok($_SERVER['REQUEST_URI'], '?');
        $root = parse_url($CFG->wwwroot);
        $origin = $root['scheme'] . '://' . $root['host'] . (isset($root['port']) ? ':' . $root['port'] : '');
        $address = clean_param($origin . $path, PARAM_URL);

        // Moodle pages must be inside the site (it may live in a subfolder).
        if (!str_starts_with($address, $CFG->wwwroot . '/')) {
            return null;
        }
        return new url($address);
    }

    /**
     * Switch to the language in the missing page's ?lang=, as Moodle does for every other page.
     *
     * The web server only passes the original query string on in REDIRECT_QUERY_STRING, so Moodle doesn't see it.
     */
    protected static function apply_requested_language(): void {
        global $SESSION;

        parse_str($_SERVER['REDIRECT_QUERY_STRING'] ?? '', $params);
        $lang = is_string($params['lang'] ?? null) ? clean_param($params['lang'], PARAM_SAFEDIR) : '';
        if ($lang !== '' && get_string_manager()->translation_exists($lang, false)) {
            $SESSION->lang = $lang;
            \core_courseformat\base::session_cache_reset_all();
        }
    }

    #[\Override]
    public function export_for_template(renderer_base $output): array {
        $sitename = format_string(get_site()->fullname, true, ['context' => context_system::instance()]);
        $homeurl = new url('/', ['redirect' => 0, 'lang' => current_language()]);

        return [
            'returnto' => get_string('pagenotfoundreturn', 'theme_gcweb', \html_writer::link($homeurl, $sitename)),
        ];
    }
}
