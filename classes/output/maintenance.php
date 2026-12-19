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

use moodle_url;
use renderable;
use renderer_base;
use templatable;

/**
 * Template context for the maintenance layout.
 *
 * When the site is in maintenance mode, the message is shown in the visitor's language and, side by side,
 * in the other official language (English or French) when it is installed. Upgrade and install pages,
 * which use the same layout, keep a single column.
 *
 * This layout runs during upgrades, so keep database and cache use to a minimum.
 *
 * @package    theme_gcweb
 * @copyright  2016-2026 TNG Consulting Inc. - www.tngconsulting.ca
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class maintenance implements renderable, templatable {
    /** @var string Page type Moodle uses for the "site under maintenance" message. */
    const MESSAGE_PAGETYPE = 'maintenance-message';

    /**
     * Constructor.
     *
     * @param string $pagetype The page type of the page being shown.
     */
    public function __construct(
        /** @var string The page type of the page being shown. */
        protected string $pagetype,
    ) {
    }

    /**
     * Choose the other official language to show next to the current one.
     *
     * French pages get English; all other pages get French. Canadian variants (such as fr_ca) are
     * preferred, then the generic language, then any other variant.
     *
     * @param string $current The current language code, for example 'en' or 'fr_ca'.
     * @param string[] $installed The installed language codes.
     * @return string|null The other language code, or null if it is not installed.
     */
    public static function other_language(string $current, array $installed): ?string {
        $target = (strtok($current, '_') === 'fr') ? 'en' : 'fr';
        $variants = array_values(array_filter($installed, function (string $lang) use ($target): bool {
            return $lang === $target || str_starts_with($lang, $target . '_');
        }));
        foreach ([$target . '_ca', $target] as $preferred) {
            if (in_array($preferred, $variants, true)) {
                return $preferred;
            }
        }
        return $variants[0] ?? null;
    }

    /**
     * Export the data for the maintenance template.
     *
     * @param renderer_base $output The renderer.
     * @return array The template context, without the 'output' renderer.
     */
    public function export_for_template(renderer_base $output): array {
        // WET-BOEW's own CSS, as on every other GCWeb page. It's a static file, so it is safe during upgrades.
        $wetboew = (new moodle_url('/theme/' . $output->get_page()->theme->name . '/framework'))->out(false);
        if ($this->pagetype !== self::MESSAGE_PAGETYPE) {
            return ['wetboew' => $wetboew, 'bilingual' => false];
        }

        $strings = get_string_manager();
        $other = self::other_language(current_language(), array_keys($strings->get_list_of_translations()));
        if ($other === null) {
            return [
                'wetboew' => $wetboew,
                'bilingual' => false,
                'title' => get_string('maintenancetitle', 'theme_gcweb'),
            ];
        }

        return [
            'wetboew' => $wetboew,
            'bilingual' => true,
            'title' => get_string('maintenancetitle', 'theme_gcweb'),
            'other' => [
                'lang' => str_replace('_', '-', $other),
                'title' => $strings->get_string('maintenancetitle', 'theme_gcweb', null, $other),
                'message' => $strings->get_string('sitemaintenance', 'admin', null, $other),
            ],
        ];
    }
}
