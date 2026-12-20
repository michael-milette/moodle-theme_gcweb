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

namespace theme_gcweb\admin;

use theme_gcweb\local\colour_scheme;

/**
 * Colour picker for the custom colour scheme.
 *
 * Only accepts colours in #rgb or #rrggbb form, so the theme can work out text colours with enough contrast.
 * Can also require a minimum contrast with white, for colours used as text on the page.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class setting_colour extends \core_admin\setting\setting\configcolourpicker {
    /** @var float Lowest contrast with white, or 0 for none. */
    protected $mincontrast;

    /**
     * Constructor.
     *
     * @param string $name Setting name.
     * @param string $visiblename Label.
     * @param string $description Description.
     * @param string $defaultsetting Default colour (#rrggbb).
     * @param float $mincontrast Lowest contrast with white, or 0 for none.
     */
    public function __construct($name, $visiblename, $description, $defaultsetting, float $mincontrast = 0) {
        $this->mincontrast = $mincontrast;
        parent::__construct($name, $visiblename, $description, $defaultsetting);
    }

    #[\Override]
    public function write_setting($data) {
        $data = trim((string) $data);
        if ($data === '') {
            $data = $this->get_defaultsetting();
        }
        $colour = colour_scheme::normalise($data);
        if ($colour === null) {
            return get_string('colourinvalid', 'theme_gcweb');
        }
        $contrast = colour_scheme::contrast_ratio($colour, '#ffffff');
        if ($this->mincontrast && $contrast < $this->mincontrast) {
            return get_string('colourlowcontrast', 'theme_gcweb', (object) [
                'contrast' => format_float(floor($contrast * 100) / 100, 2),
                'minimum' => format_float($this->mincontrast, 1),
            ]);
        }
        return $this->config_write($this->name, $colour) ? '' : get_string('errorsetting', 'admin');
    }
}
