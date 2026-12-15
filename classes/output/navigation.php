<?php
// This file is part of the GCWeb theme for Moodle - https://moodle.org/
//
// GCWeb is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// GCWeb is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

namespace theme_gcweb\output;

use core\context\course as context_course;
use core\navigation\output\more_menu;
use core\output\renderer_base;
use core\output\select_menu;
use moodle_page;
use stdClass;

/**
 * Moodle 5.3 navigation (primary, secondary, course index) for the GCWeb layouts.
 *
 * Replaces the flat navigation drawer that was removed in Moodle 4.0.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc.
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class navigation {
    /** @var string User preference that stores whether the course index is open. Registered by theme_boost. */
    public const COURSEINDEX_PREFERENCE = 'drawer-open-index';

    /**
     * Keys of the primary navigation items that Moodle adds, in menu order. Calendar is only added for guests.
     *
     * Used by the "primarynavitems" setting, which lists the items to show.
     */
    public const PRIMARY_ITEMS = ['home', 'myhome', 'mycourses', 'calendar', 'siteadminnode'];

    /** @var string Home page secondary navigation: always shown, as in Moodle. */
    public const HOMENAV_ALWAYS = 'always';
    /** @var string Home page secondary navigation: only for users who can edit the Home page (admins and managers). */
    public const HOMENAV_MANAGERS = 'managers';
    /** @var string Home page secondary navigation: only when edit mode is on. */
    public const HOMENAV_EDITING = 'editing';
    /** @var string Home page secondary navigation: never shown. */
    public const HOMENAV_NEVER = 'never';

    /**
     * Primary navigation keys that can be hidden on course pages, by theme setting.
     *
     * The settings keep their legacy "coursenavdrawer" names so saved values carry over from Moodle 3.x.
     */
    protected const COURSE_PRIMARY_ITEMS = [
        'coursenavdrawersitehome' => 'home',
        'coursenavdrawermyhome' => 'myhome',
        'coursenavdrawermycourses' => 'mycourses',
        'coursenavdrawercalendar' => 'calendar',
    ];

    /** @var string|null Cached course index HTML. */
    protected ?string $courseindex = null;

    /**
     * Constructor.
     *
     * @param moodle_page $page The page being rendered.
     * @param renderer_base $output The renderer for the page.
     * @param stdClass $config The theme_gcweb plugin configuration.
     */
    public function __construct(
        /** @var moodle_page The page being rendered. */
        protected moodle_page $page,
        /** @var renderer_base The renderer for the page. */
        protected renderer_base $output,
        /** @var stdClass The theme_gcweb plugin configuration. */
        protected stdClass $config,
    ) {
    }

    /**
     * Primary navigation items (Home, Dashboard, My courses, Calendar, Site administration) for the WET menu.
     *
     * Custom menu items are not included because the WET menu already renders them, so they are never hidden here.
     *
     * @return array List of items in the format used by the core/custom_menu_item template.
     */
    public function primary_items(): array {
        $primary = new primary_navigation($this->page);
        $items = $primary->get_items();

        $hidden = $this->hidden_primary_keys();
        $items = array_values(array_filter($items, fn(array $item): bool => !in_array($item['key'] ?? '', $hidden, true)));

        // Drop dividers left at the start or end of the list after filtering.
        while ($items && !empty(reset($items)['divider'])) {
            array_shift($items);
        }
        while ($items && !empty(end($items)['divider'])) {
            array_pop($items);
        }
        return $items;
    }

    /**
     * Primary navigation keys hidden on this page by the theme settings.
     *
     * The "primarynavitems" setting applies to all pages. The course navigation settings also apply on course pages.
     *
     * @return string[]
     */
    protected function hidden_primary_keys(): array {
        $hidden = [];
        // The setting lists the items to show. If it was never saved, for example right after an upgrade, show them all.
        $shown = $this->config->primarynavitems ?? null;
        if ($shown !== null) {
            $hidden = array_diff(self::PRIMARY_ITEMS, explode(',', $shown));
        }
        if (!in_array($this->page->pagelayout, ['course', 'incourse'], true)) {
            return $hidden;
        }
        foreach (self::COURSE_PRIMARY_ITEMS as $setting => $key) {
            if (empty($this->config->$setting)) {
                $hidden[] = $key;
            }
        }
        return $hidden;
    }

    /**
     * Whether this page shows the secondary navigation.
     *
     * On the Home page, the "homesecondarynav" setting decides. If it was never saved, show it only in edit mode.
     *
     * @return bool
     */
    public function shows_secondary(): bool {
        if (!$this->page->has_secondary_navigation()) {
            return false;
        }
        if ($this->page->pagelayout !== 'frontpage') {
            return true;
        }
        return match ($this->config->homesecondarynav ?? self::HOMENAV_EDITING) {
            self::HOMENAV_ALWAYS => true,
            self::HOMENAV_MANAGERS => has_capability('moodle/course:update', $this->page->context),
            self::HOMENAV_NEVER => false,
            default => $this->page->user_is_editing(),
        };
    }

    /**
     * Secondary navigation (course and activity tabs) exported for the core/moremenu template.
     *
     * @return array|false False if the page has no secondary navigation.
     */
    public function secondary(): array|false {
        if (!$this->shows_secondary()) {
            return false;
        }
        if (in_array($this->page->pagelayout, ['course', 'incourse'], true) && empty($this->config->coursenavdrawercontentbank)) {
            $contentbank = $this->page->secondarynav->find('contentbank', null);
            if ($contentbank) {
                $contentbank->remove();
            }
        }
        $tablist = $this->page->has_tablist_secondary_navigation();
        $moremenu = new more_menu($this->page->secondarynav, 'nav-tabs', true, $tablist);
        return $moremenu->export_for_template($this->output) ?: false;
    }

    /**
     * Tertiary navigation selector shown when the secondary navigation has an overflow menu.
     *
     * @return array|false
     */
    public function overflow(): array|false {
        if (!$this->shows_secondary()) {
            return false;
        }
        $overflowdata = $this->page->secondarynav->get_overflow_menu_data();
        if ($overflowdata === null) {
            return false;
        }
        $selectmenu = new select_menu('tertiarynavigation', $overflowdata->urls, $overflowdata->selected);
        $selectmenu->set_label($overflowdata->label, $overflowdata->labelattributes);
        return $selectmenu->export_for_template($this->output);
    }

    /**
     * Course index HTML, or an empty string if this user should not see it on this page.
     *
     * When the "shownavdrawer" setting is off, only users who can update the course see the course index.
     *
     * @return string
     */
    public function course_index(): string {
        if ($this->courseindex !== null) {
            return $this->courseindex;
        }
        $this->courseindex = '';
        if (!isloggedin() || isguestuser()) {
            return '';
        }
        $course = $this->page->course;
        if (empty($this->config->shownavdrawer) && $course->id != SITEID
                && !has_capability('moodle/course:update', context_course::instance($course->id))) {
            return '';
        }
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        $this->courseindex = core_course_drawer();
        return $this->courseindex;
    }

    /**
     * Whether the course index starts open. Uses the user's saved choice, or the "navdraweropen" setting.
     *
     * @return bool
     */
    public function course_index_open(): bool {
        if ($this->course_index() === '') {
            return false;
        }
        // Same comparison as theme_boost: the drawer JavaScript saves the preference as a boolean.
        return get_user_preferences(self::COURSEINDEX_PREFERENCE, !empty($this->config->navdraweropen)) == true;
    }
}
