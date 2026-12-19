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

use core\context\course as context_course;
use core\navigation\breadcrumb_navigation_node;
use core\navigation\navigation_node;
use core\output\action_link;
use core\url;
use core_admin\local\settings\linkable_settings_page;
use core_admin\setting\tree\category;
use moodle_page;

/**
 * The breadcrumb trail ("You are here") for a page.
 *
 * Starts from Moodle's own trail and fills in the steps that Moodle leaves out:
 *
 * - On site administration pages, the categories from the admin tree that lead to the page.
 * - On a few core pages that have no trail or an incomplete one (edit profile, participants
 *   and calendar), the steps that lead to the page.
 * - On course pages, the course, if Moodle left it out (for example on course administration).
 *
 * Steps that are already in Moodle's trail are not added again.
 *
 * @package    theme_gcweb
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette <www.tngconsulting.ca>
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class breadcrumbs {
    /** @var int "First breadcrumb" setting: leave out "Home". */
    public const HOME_HIDE = 0;

    /** @var int "First breadcrumb" setting: show Moodle's "Home" item. */
    public const HOME_SHOW = 1;

    /** @var int "First breadcrumb" setting: show the site name instead of "Home". */
    public const HOME_SITENAME = 2;

    /**
     * Constructor.
     *
     * @param moodle_page $page The page to build the trail for.
     */
    public function __construct(
        /** @var moodle_page The page to build the trail for. */
        protected moodle_page $page,
    ) {
    }

    /**
     * The breadcrumb items to show, from the first ("Home") to the current page.
     *
     * The "First breadcrumb" and "Current page in breadcrumbs" settings decide whether the
     * first and last items are shown. Like on Canada.ca, the current page is left out by default.
     *
     * @return breadcrumb_navigation_node[]
     */
    public function get_items(): array {
        $items = $this->get_trail();
        $config = get_config('theme_gcweb');
        $home = (int) ($config->breadcrumbhome ?? self::HOME_SITENAME);
        $showcurrent = !empty($config->breadcrumbcurrentpage);

        // A trail of one item, such as "Home" on the site home page, is kept.
        if (!$showcurrent && count($items) > 1) {
            array_pop($items);
        }
        if ($items && $this->is_home($items[0]) && $home !== self::HOME_SHOW) {
            if ($home === self::HOME_HIDE) {
                array_shift($items);
            } else {
                $items[0] = $this->site_name_item($items[0]);
            }
        }

        foreach ($items as $item) {
            $item->set_last(false);
        }
        if ($items && $showcurrent) {
            end($items)->set_last(true);
        }
        return $items;
    }

    /**
     * The full trail, from "Home" to the current page, before the theme settings are applied.
     *
     * @return breadcrumb_navigation_node[]
     */
    public function get_trail(): array {
        $items = $this->page->navbar->get_items();
        $steps = $this->admin_steps() ?: $this->page_steps();
        if ($steps) {
            $items = $this->add_missing_steps($items, $steps);
        }
        return $this->remove_repeats($items);
    }

    /**
     * Whether a breadcrumb item is Moodle's first item ("Home" or "Dashboard").
     *
     * @param navigation_node $item
     * @return bool
     */
    protected function is_home(navigation_node $item): bool {
        return $item->text === $this->page->navigation->text;
    }

    /**
     * A copy of the "Home" item that shows the site name instead.
     *
     * @param navigation_node $home
     * @return breadcrumb_navigation_node
     */
    protected function site_name_item(navigation_node $home): breadcrumb_navigation_node {
        global $SITE;

        $name = format_string($SITE->fullname, true, ['context' => \core\context\system::instance()]);
        return new breadcrumb_navigation_node(['text' => $name, 'key' => $home->key, 'action' => $home->action]);
    }

    /**
     * Add the steps that are not in the trail yet, keeping the order of the steps.
     *
     * Each missing step goes right after the step before it. Missing steps at the start go
     * right after "Home".
     *
     * @param breadcrumb_navigation_node[] $items Moodle's trail.
     * @param breadcrumb_navigation_node[] $steps The steps that lead to the page, without "Home".
     * @return breadcrumb_navigation_node[]
     */
    protected function add_missing_steps(array $items, array $steps): array {
        $items = array_values($items);
        if (!$items) {
            $items[] = $this->home();
        }
        $hometext = $this->page->navigation->text;
        $position = 0;
        foreach ($items as $index => $item) {
            if ($item->text === $hometext) {
                $position = $index + 1;
                break;
            }
        }
        foreach ($steps as $step) {
            $found = null;
            for ($index = $position; $index < count($items); $index++) {
                if ($this->same_step($items[$index], $step)) {
                    $found = $index;
                    break;
                }
            }
            if ($found === null) {
                array_splice($items, $position, 0, [$step]);
                $position++;
            } else {
                $position = $found + 1;
            }
        }
        return $items;
    }

    /**
     * Whether two breadcrumb items are the same step: same text or same link.
     *
     * @param navigation_node $item
     * @param navigation_node $step
     * @return bool
     */
    protected function same_step(navigation_node $item, navigation_node $step): bool {
        if ($item->get_content() === $step->get_content()) {
            return true;
        }
        $itemurl = $this->item_url($item);
        $stepurl = $this->item_url($step);
        return $itemurl && $stepurl && $itemurl->compare($stepurl, URL_MATCH_EXACT);
    }

    /**
     * Remove repeated items.
     *
     * Boost removes items with the same text and link. For example, on the site home page
     * Moodle's trail would otherwise be "Home > Home". Items next to each other with the same
     * text are also removed, such as "Notes > Notes" on the course notes page. The last copy is kept.
     *
     * @param breadcrumb_navigation_node[] $items
     * @return breadcrumb_navigation_node[]
     */
    protected function remove_repeats(array $items): array {
        $kept = [];
        $seen = [];
        $nexttext = null;
        // Walk backwards so that the last copy of a repeated item is the one kept.
        foreach (array_reverse($items) as $item) {
            $text = $item->get_content();
            if ($text === $nexttext) {
                continue;
            }
            $nexttext = $text;
            $url = $this->item_url($item);
            if ($url) {
                $key = $text . '|' . $url->out(false);
                if (isset($seen[$key])) {
                    continue;
                }
                $seen[$key] = true;
            }
            $kept[] = $item;
        }
        return array_reverse($kept);
    }

    /**
     * On site administration pages, the steps from "Site administration" to the page.
     *
     * The page is found in the admin tree by its section name or, for pages outside admin/,
     * by its address.
     *
     * @return breadcrumb_navigation_node[] Empty if this is not a page from the admin tree.
     */
    protected function admin_steps(): array {
        global $CFG;

        if (!str_starts_with($this->page->pagetype, 'admin-') || during_initial_install()) {
            return [];
        }
        require_once($CFG->libdir . '/adminlib.php');

        $section = null;
        if (preg_match('/^admin-setting-(.+)$/', $this->page->pagetype, $matches)) {
            $section = $matches[1];
        }
        $match = $this->find_admin_page(admin_get_root(false, false), [], $section);
        if (!$match) {
            return [];
        }

        [$adminpage, $categories] = $match;
        $adminhome = new url('/admin/search.php');
        $steps = [$this->step(get_string('administrationsite'), $adminhome)];
        foreach ($categories as $category) {
            $steps[] = $this->step($category->visiblename, $category->get_settings_page_url());
        }
        // The admin search page is "Site administration" itself.
        if (!$adminpage->get_settings_page_url()->compare($adminhome, URL_MATCH_BASE)) {
            $steps[] = $this->step($adminpage->visiblename, $adminpage->get_settings_page_url());
        }
        return $steps;
    }

    /**
     * Find a page in the admin tree, with the categories that lead to it.
     *
     * @param category $category The category to search in.
     * @param category[] $parents The categories that lead to $category, without the root.
     * @param string|null $section The page name, if known. Otherwise, the page is found by address.
     * @param int $score Out: how closely the page found matches the address.
     * @return array|null [page, categories] or null if not found.
     */
    protected function find_admin_page(category $category, array $parents, ?string $section, int &$score = -1): ?array {
        $best = null;
        foreach ($category->get_children() as $child) {
            if (!$child->check_access()) {
                continue;
            }
            if ($child instanceof category) {
                if ($section !== null && $child->name === $section) {
                    return [$child, $parents];
                }
                $found = $this->find_admin_page($child, array_merge($parents, [$child]), $section, $score);
                if ($found) {
                    $best = $found;
                    if ($section !== null) {
                        return $best;
                    }
                }
                continue;
            }
            if (!$child instanceof linkable_settings_page) {
                continue;
            }
            if ($section !== null) {
                if ($child->name === $section) {
                    return [$child, $parents];
                }
                continue;
            }
            // Several pages can share an address. Choose the one whose parameters match the most.
            $url = $child->get_settings_page_url();
            if ($url->compare($this->page->url, URL_MATCH_PARAMS) && count($url->params()) > $score) {
                $score = count($url->params());
                $best = [$child, $parents];
            }
        }
        return $best;
    }

    /**
     * Steps for core pages that have no trail, or an incomplete one.
     *
     * @return breadcrumb_navigation_node[]
     */
    protected function page_steps(): array {
        global $USER;

        $course = $this->page->course;
        $incourse = !empty($course->id) && $course->id != SITEID;
        $coursestep = $incourse ? [$this->course_step()] : [];

        switch ($this->page->pagetype) {
            case 'user-edit':
                if ($incourse) {
                    return [];
                }
                $userid = (int) $this->page->url->get_param('id') ?: $USER->id;
                $profile = $userid == $USER->id ? get_string('profile') : $this->user_name($userid);
                return [
                    $this->step($profile, new url('/user/profile.php', ['id' => $userid])),
                    $this->step(get_string('editmyprofile'), $this->page->url),
                ];

            case 'course-view-participants':
                return array_merge($coursestep, [
                    $this->step(get_string('participants'), new url('/user/index.php', ['id' => $course->id])),
                ]);

            case 'calendar-view':
                $params = ['view' => 'month'];
                if ($incourse) {
                    $params['course'] = $course->id;
                }
                return array_merge($coursestep, [
                    $this->step(get_string('calendar', 'calendar'), new url('/calendar/view.php', $params)),
                ]);
        }
        // Any other course page, such as course administration, starts with its course.
        return $coursestep;
    }

    /**
     * The step for the page's course, named the way Moodle names it in the navigation.
     *
     * @return breadcrumb_navigation_node
     */
    protected function course_step(): breadcrumb_navigation_node {
        global $CFG;

        $course = $this->page->course;
        $name = empty($CFG->navshowfullcoursenames) ? $course->shortname : $course->fullname;
        $context = context_course::instance($course->id);
        return $this->step(format_string($name, true, ['context' => $context]), new url('/course/view.php', ['id' => $course->id]));
    }

    /**
     * The full name of a user, or an empty string if the user does not exist.
     *
     * @param int $userid
     * @return string
     */
    protected function user_name(int $userid): string {
        $user = \core_user::get_user($userid);
        return $user ? fullname($user) : get_string('profile');
    }

    /**
     * The "Home" item, the way Moodle makes it.
     *
     * @return breadcrumb_navigation_node
     */
    protected function home(): breadcrumb_navigation_node {
        $root = $this->page->navigation;
        return new breadcrumb_navigation_node([
            'text' => $root->text,
            'shorttext' => $root->shorttext,
            'key' => $root->key,
            'action' => $root->action,
        ]);
    }

    /**
     * A breadcrumb item.
     *
     * @param string $text Text that is already formatted and safe to show.
     * @param url $url
     * @return breadcrumb_navigation_node
     */
    protected function step(string $text, url $url): breadcrumb_navigation_node {
        return new breadcrumb_navigation_node(['text' => $text, 'action' => $url]);
    }

    /**
     * The link of a breadcrumb item.
     *
     * @param navigation_node $item
     * @return url|null
     */
    protected function item_url(navigation_node $item): ?url {
        $action = $item->action instanceof action_link ? $item->action->url : $item->action;
        if ($action instanceof url) {
            return $action;
        }
        if (is_string($action) && $action !== '') {
            return new url($action);
        }
        return null;
    }
}
