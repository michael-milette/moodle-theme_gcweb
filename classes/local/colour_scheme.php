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

/**
 * The theme's colour schemes.
 *
 * A colour scheme is a set of values for the theme's colour roles ($gcweb-* variables in
 * scss/gcweb/_variables.scss). They are added to the theme's SCSS as !default values, after the
 * "Raw initial SCSS" setting, so an administrator can still override any role there.
 *
 * - GCWeb for Applications: the theme's own colours (no changes).
 * - GC Design System colours: the light header, menu and side navigation of the GC Design System.
 * - Custom colours: 4 colours chosen by the administrator. The text colour of each band and every shade
 *   is worked out here, so text always has at least 4.5:1 contrast with its background (WCAG 2.2 AA).
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class colour_scheme {
    /** @var string GCWeb for Applications (default). */
    const GCWEB = 'gcweb';

    /** @var string GC Design System colours. */
    const GCDS = 'gcds';

    /** @var string Custom colours. */
    const CUSTOM = 'custom';

    /** @var float Lowest contrast allowed between text and its background (WCAG 2.2 AA, 1.4.3). */
    const MIN_TEXT_CONTRAST = 4.5;

    /** @var float A course index with less contrast than this against the white page gets a line along its edge. */
    const MIN_SEPARATION_CONTRAST = 1.5;

    /** @var string[] Custom colour settings and their defaults (the GCWeb for Applications colours). */
    const CUSTOM_COLOURS = [
        'colourappbar' => '#38414d',
        'colourmenu' => '#e1e4e7',
        'colourcourseindex' => '#26374a',
        'colouraccent' => '#2572b4',
    ];

    /** @var string[] Text colours to choose from on custom colours, best looking first. */
    const TEXT_COLOURS = ['#ffffff', '#333333', '#000000'];

    /**
     * GCWeb for Applications default colours (matching scss/gcweb/_variables.scss).
     * Used when switching back to the gcweb subtheme via URL/cookie override on a site set to gcds or custom.
     *
     * @var string[] Colour role => colour.
     */
    const GCWEB_COLOURS = [
        'appbar-bg' => '#38414d',
        'appbar-color' => '#ffffff',
        'appbar-account-bg' => '#ffffff',
        'appbar-account-color' => '#335075',
        'appbar-account-active-color' => '#ffffff',
        'appbar-btn-bg' => '#335075',
        'appbar-btn-active-bg' => '#243850',
        'appbar-search-bg' => '#243850',
        'menu-bg' => '#e1e4e7',
        'menu-border' => '#d3d4d8',
        'menu-top-border' => '#d3d4d8',
        'menu-divider' => '#d3d4d8',
        'menu-color' => '#335075',
        'menu-hover-bg' => '#eeeff1',
        'submenu-bg' => '#c9cfd4',
        'submenu-border' => '#243850',
        'submenu-color' => '#444444',
        'submenu-more-bg' => '#b1b9c0',
        'appbar-mobile-bg' => '#e1e4e7',
        'mobilemenu-header-bg' => '#2e5274',
        'mobilemenu-bg' => '#0e4164',
        'mobilemenu-info-bg' => '#193451',
        'mobilemenu-info-border' => '#061e38',
        'search-btn-bg' => '#26374a',
        'search-btn-hover-bg' => '#444444',
        'courseindex-bg' => '#26374a',
        'courseindex-border' => 'transparent',
        'courseindex-color' => '#ffffff',
        'courseindex-hover-bg' => 'rgba(255, 255, 255, 0.1)',
        'courseindex-focus-color' => '#ffffff',
        'courseindex-current-bg' => '#ffffff',
        'courseindex-current-color' => '#26374a',
        'primary' => '#2572b4',
        'btn-primary-hover-bg' => '#1c578a',
        'link-color' => '#284162',
        'link-hover-color' => '#0535d2',
        'focus-ring-color' => '#0535d2',
        'focus-outline-color' => '#284162',
    ];

    /**
     * GC Design System colours, from https://design-system.canada.ca/assets/gcds/gcds.css (v1.8.0, 2026-12-19).
     *
     * @var string[] Colour role => colour.
     */
    const GCDS_COLOURS = [
        // Header (--gcds-header-brand-border-color, --gcds-text-primary).
        'appbar-bg' => '#ffffff',
        'appbar-color' => '#333333',
        // Account buttons, like primary buttons (--gcds-button-primary-*).
        'appbar-account-bg' => '#26374a',
        'appbar-account-color' => '#ffffff',
        'appbar-account-active-color' => '#ffffff',
        'appbar-btn-bg' => '#26374a',
        'appbar-btn-active-bg' => '#1f497a',
        'appbar-search-bg' => '#1f497a',
        // Top navigation (--gcds-top-nav-*, --gcds-nav-link-top-nav-*, --gcds-nav-group-top-nav-*).
        'menu-bg' => '#ffffff',
        'menu-border' => '#d9d9d9',
        // Line above the menu: thicker and dark, like GC Drupal (https://gcdrupal.ca). No lines between items.
        'menu-top-border' => '#000000',
        'menu-divider' => 'transparent',
        'menu-color' => '#595959',
        'menu-hover-bg' => '#d9d9d9',
        'submenu-bg' => '#ffffff',
        'submenu-border' => '#26374a',
        'submenu-color' => '#333333',
        'submenu-more-bg' => '#e6e6e6',
        'appbar-mobile-bg' => '#ffffff',
        // Menu panel on phones. The GC Design System has none, so it uses the dark button and link colours.
        'mobilemenu-header-bg' => '#1f497a',
        'mobilemenu-bg' => '#26374a',
        'mobilemenu-info-bg' => '#1c2938',
        'mobilemenu-info-border' => '#0f1720',
        // Search button, like primary buttons (--gcds-button-primary-*).
        'search-btn-bg' => '#26374a',
        'search-btn-hover-bg' => '#1f497a',
        // Side navigation (--gcds-nav-link-*). The border is the top navigation border.
        'courseindex-bg' => '#ffffff',
        'courseindex-border' => '#d9d9d9',
        'courseindex-color' => '#1f497a',
        'courseindex-hover-bg' => '#f2f2f2',
        'courseindex-focus-color' => '#1354ec',
        'courseindex-current-bg' => '#d6e4f5',
        'courseindex-current-color' => '#26374a',
        // Buttons, links and focus (--gcds-button-primary-*, --gcds-link-*, --gcds-focus-*).
        'primary' => '#26374a',
        'btn-primary-hover-bg' => '#1f497a',
        'link-color' => '#1f497a',
        'link-hover-color' => '#1354ec',
        'focus-ring-color' => '#1354ec',
        'focus-outline-color' => '#1354ec',
    ];

    /**
     * GC Design System sizes that are not colours. They are emitted like the colour roles.
     *
     * @var string[] SCSS variable name (without $gcweb-) => value.
     */
    const GCDS_STYLES = [
        // Line above the menu, as thick as on GC Drupal.
        'menu-top-border-width' => '3px',
        // Dropdown menus are floating cards with underlined links (--gcds-nav-group-top-nav-dropdown-*).
        'submenu-style' => 'card',
    ];

    /**
     * The colour scheme choices, for the setting.
     *
     * @return string[] Scheme => name.
     */
    public static function get_choices(): array {
        return [
            self::GCWEB => get_string('colourschemeapplications', 'theme_gcweb'),
            self::GCDS => get_string('colourschemegcds', 'theme_gcweb'),
            self::CUSTOM => get_string('colourschemecustom', 'theme_gcweb'),
        ];
    }

    /**
     * The colour roles of the theme's colour scheme setting.
     *
     * @param \stdClass $settings The theme settings.
     * @return string[] Colour role => colour. Empty for GCWeb for Applications.
     */
    public static function get_colours(\stdClass $settings): array {
        $scheme = $settings->colourscheme ?? self::GCWEB;
        if ($scheme === self::GCDS) {
            return self::GCDS_COLOURS;
        }
        if ($scheme === self::CUSTOM) {
            return self::get_custom_colours_from_settings($settings);
        }
        return [];
    }

    /**
     * Resolve custom colour roles from saved theme settings, falling back to safe defaults.
     *
     * @param \stdClass $settings The theme settings.
     * @return string[] Colour role => colour.
     */
    protected static function get_custom_colours_from_settings(\stdClass $settings): array {
        $colours = [];
        foreach (self::CUSTOM_COLOURS as $name => $default) {
            $colour = self::normalise($settings->$name ?? '');
            $colours[$name] = $colour ?? $default;
        }
        // A saved accent that is too light for links on white falls back to the default.
        if (self::contrast_ratio($colours['colouraccent'], '#ffffff') < self::MIN_TEXT_CONTRAST) {
            $colours['colouraccent'] = self::CUSTOM_COLOURS['colouraccent'];
        }
        return self::get_custom_colours(
            $colours['colourappbar'],
            $colours['colourmenu'],
            $colours['colourcourseindex'],
            $colours['colouraccent']
        );
    }

    /**
     * The colour roles for custom colours.
     *
     * Each band gets the text colour that reads best on it. Hover and other shades move towards the text
     * colour, or away from it when that would lower the contrast below 4.5:1.
     *
     * @param string $appbar Site name band (#rrggbb).
     * @param string $menu Main menu band (#rrggbb).
     * @param string $courseindex Course index drawer (#rrggbb).
     * @param string $accent Links, primary buttons and current items (#rrggbb). Needs 4.5:1 contrast with white.
     * @return string[] Colour role => colour.
     */
    public static function get_custom_colours(string $appbar, string $menu, string $courseindex, string $accent): array {
        $appbartext = self::text_colour($appbar);
        $menutext = self::text_colour($menu);
        $courseindextext = self::text_colour($courseindex);
        $accentdark = self::mix('#000000', $accent, 25);

        return [
            'appbar-bg' => $appbar,
            'appbar-color' => $appbartext,
            'appbar-account-bg' => $appbartext,
            'appbar-account-color' => $appbar,
            'appbar-account-active-color' => '#ffffff',
            'appbar-btn-bg' => $accent,
            'appbar-btn-active-bg' => $accentdark,
            'appbar-search-bg' => $accentdark,
            'menu-bg' => $menu,
            'menu-border' => self::shade($menu, $menutext, 15),
            'menu-color' => $menutext,
            'menu-hover-bg' => self::shade($menu, $menutext, 8),
            'submenu-bg' => self::shade($menu, $menutext, 12),
            'submenu-border' => $accent,
            'submenu-color' => $menutext,
            'submenu-more-bg' => self::shade($menu, $menutext, 20),
            'appbar-mobile-bg' => $menu,
            'mobilemenu-header-bg' => $accent,
            'mobilemenu-bg' => $accentdark,
            'mobilemenu-info-bg' => self::mix('#000000', $accent, 40),
            'mobilemenu-info-border' => self::mix('#000000', $accent, 65),
            'search-btn-bg' => $accent,
            'search-btn-hover-bg' => $accentdark,
            'courseindex-bg' => $courseindex,
            // A course index almost as light as the page gets a line to separate it.
            'courseindex-border' => self::contrast_ratio($courseindex, '#ffffff') < self::MIN_SEPARATION_CONTRAST
                ? self::shade($courseindex, $courseindextext, 15) : 'transparent',
            'courseindex-color' => $courseindextext,
            'courseindex-hover-bg' => self::shade($courseindex, $courseindextext, 10),
            'courseindex-focus-color' => $courseindextext,
            'courseindex-current-bg' => $courseindextext,
            'courseindex-current-color' => $courseindex,
            'primary' => $accent,
            'btn-primary-hover-bg' => $accentdark,
            'link-color' => $accent,
            'link-hover-color' => $accentdark,
        ];
    }

    /**
     * The SCSS that sets the colour roles (and other values) of the theme's colour scheme.
     *
     * @param \stdClass $settings The theme settings.
     * @return string SCSS, or an empty string for GCWeb for Applications.
     */
    public static function get_scss(\stdClass $settings): string {
        $values = self::get_colours($settings);
        if (($settings->colourscheme ?? '') === self::GCDS) {
            $values += self::GCDS_STYLES;
        }
        $scss = '';
        foreach ($values as $name => $value) {
            $scss .= '$gcweb-' . $name . ': ' . $value . " !default;\n";
        }
        return $scss;
    }

    /**
     * Runtime CSS custom-property overrides for per-user subtheme switching (?subtheme=gcweb|gcds|custom).
     *
     * Scoped to [data-gcweb-subtheme-override="..."]:not([data-bs-theme="dark"]) so:
     * - Normal site operation without a cookie override is untouched (and scsspre overrides still win).
     * - Dark mode ([data-bs-theme="dark"]) always takes precedence over light subtheme colours.
     *
     * @param \stdClass $settings The theme settings.
     * @return string CSS rules.
     */
    public static function get_override_scss(\stdClass $settings): string {
        $schemes = [
            self::GCWEB => self::GCWEB_COLOURS,
            self::GCDS => self::GCDS_COLOURS,
            self::CUSTOM => self::get_custom_colours_from_settings($settings) + [
                'menu-top-border' => self::shade(
                    self::normalise($settings->colourmenu ?? '') ?? self::CUSTOM_COLOURS['colourmenu'],
                    self::text_colour(self::normalise($settings->colourmenu ?? '') ?? self::CUSTOM_COLOURS['colourmenu']),
                    15
                ),
                'menu-divider' => self::shade(
                    self::normalise($settings->colourmenu ?? '') ?? self::CUSTOM_COLOURS['colourmenu'],
                    self::text_colour(self::normalise($settings->colourmenu ?? '') ?? self::CUSTOM_COLOURS['colourmenu']),
                    15
                ),
                'focus-ring-color' => self::GCWEB_COLOURS['focus-ring-color'],
                'focus-outline-color' => self::GCWEB_COLOURS['focus-outline-color'],
            ],
        ];

        $scss = '';
        foreach ($schemes as $scheme => $roles) {
            $scss .= "[data-gcweb-subtheme-override=\"{$scheme}\"]:not([data-bs-theme=\"dark\"]) {\n";
            foreach ($roles as $role => $value) {
                $scss .= "    --gcweb-{$role}: {$value};\n";
            }
            $primary = $roles['primary'];
            $primaryhover = $roles['btn-primary-hover-bg'];
            $link = $roles['link-color'];
            $linkhover = $roles['link-hover-color'];
            $focus = $roles['focus-ring-color'] ?? self::GCWEB_COLOURS['focus-ring-color'];
            $primaryrgb = implode(', ', self::rgb($primary));
            $linkrgb = implode(', ', self::rgb($link));
            $linkhoverrgb = implode(', ', self::rgb($linkhover));

            $scss .= "    --bs-primary: {$primary};\n";
            $scss .= "    --bs-primary-rgb: {$primaryrgb};\n";
            $scss .= "    --bs-link-color: {$link};\n";
            $scss .= "    --bs-link-color-rgb: {$linkrgb};\n";
            $scss .= "    --bs-link-hover-color: {$linkhover};\n";
            $scss .= "    --bs-link-hover-color-rgb: {$linkhoverrgb};\n";
            $scss .= "    --mds-bg-interactive-primary-default: {$primary};\n";
            $scss .= "    --mds-bg-interactive-primary-hover: {$primaryhover};\n";
            $scss .= '    --mds-bg-interactive-primary-active: ' . self::mix('#000000', $primary, 40) . ";\n";
            $scss .= '    --mds-bg-interactive-primary-disabled: ' . self::mix('#ffffff', $primary, 60) . ";\n";
            $scss .= '    --mds-bg-interactive-primary-default-light: ' . self::mix('#ffffff', $primary, 90) . ";\n";
            $scss .= "    --mds-border-interactive-primary-active: {$primaryhover};\n";
            $scss .= '    --mds-border-interactive-primary-disabled: ' . self::mix('#ffffff', $primary, 50) . ";\n";
            $scss .= "    --mds-bg-feedback-primary-default: {$primary};\n";
            $scss .= '    --mds-bg-feedback-primary-subtle: ' . self::mix('#ffffff', $primary, 80) . ";\n";
            $scss .= '    --mds-bg-feedback-primary-light: ' . self::mix('#ffffff', $primary, 90) . ";\n";
            $scss .= '    --mds-border-feedback-primary: ' . self::mix('#ffffff', $primary, 60) . ";\n";
            $scss .= '    --mds-text-feedback-primary: ' . self::mix('#000000', $primary, 60) . ";\n";
            $scss .= "    --mds-text-link-primary-default: {$link};\n";
            $scss .= "    --mds-text-link-primary-hover: {$linkhover};\n";
            $scss .= '    --mds-text-link-primary-disabled: ' . self::mix('#ffffff', $link, 50) . ";\n";
            $scss .= "    --mds-focus-default: {$focus};\n";
            $scss .= "}\n";
        }
        return $scss;
    }

    /**
     * A colour in #rrggbb form.
     *
     * @param string $colour A colour as #rgb or #rrggbb, with or without the #.
     * @return string|null Lower case #rrggbb, or null if it isn't one of those forms.
     */
    public static function normalise(string $colour): ?string {
        $colour = strtolower(ltrim(trim($colour), '#'));
        if (preg_match('/^[0-9a-f]{3}$/', $colour)) {
            $colour = $colour[0] . $colour[0] . $colour[1] . $colour[1] . $colour[2] . $colour[2];
        }
        return preg_match('/^[0-9a-f]{6}$/', $colour) ? '#' . $colour : null;
    }

    /**
     * The contrast ratio between 2 colours, as defined by WCAG 2.2.
     *
     * @param string $colour1 A colour (#rrggbb).
     * @param string $colour2 Another colour (#rrggbb).
     * @return float From 1 to 21.
     */
    public static function contrast_ratio(string $colour1, string $colour2): float {
        $l1 = self::luminance($colour1);
        $l2 = self::luminance($colour2);
        return (max($l1, $l2) + 0.05) / (min($l1, $l2) + 0.05);
    }

    /**
     * The text colour that reads best on a background: white, dark grey or black.
     *
     * Black or white always gives at least 4.58:1, so the result always meets 4.5:1.
     *
     * @param string $background The background (#rrggbb).
     * @return string The text colour (#rrggbb).
     */
    public static function text_colour(string $background): string {
        // White or GCWeb's dark grey, whichever has more contrast, unless neither is enough.
        [$light, $dark, $black] = self::TEXT_COLOURS;
        $best = self::contrast_ratio($background, $light) >= self::contrast_ratio($background, $dark) ? $light : $dark;
        if (self::contrast_ratio($background, $best) >= self::MIN_TEXT_CONTRAST) {
            return $best;
        }
        return self::contrast_ratio($background, $light) >= self::contrast_ratio($background, $black) ? $light : $black;
    }

    /**
     * A shade of a background, for hover, borders and open menus.
     *
     * Moves the background towards the text colour, or away from it if that would leave the text with less
     * than 4.5:1 contrast.
     *
     * @param string $background The background (#rrggbb).
     * @param string $text The text on it (#rrggbb).
     * @param int $weight How far to move, in percent.
     * @return string The shade (#rrggbb).
     */
    public static function shade(string $background, string $text, int $weight): string {
        $shade = self::mix($text, $background, $weight);
        if (self::contrast_ratio($shade, $text) >= self::MIN_TEXT_CONTRAST) {
            return $shade;
        }
        $away = self::luminance($text) > self::luminance($background) ? '#000000' : '#ffffff';
        return self::mix($away, $background, $weight);
    }

    /**
     * Mix 2 colours, like Sass's mix() function.
     *
     * @param string $colour1 A colour (#rrggbb).
     * @param string $colour2 Another colour (#rrggbb).
     * @param int $weight How much of the first colour, in percent.
     * @return string The mix (#rrggbb).
     */
    public static function mix(string $colour1, string $colour2, int $weight): string {
        $rgb1 = self::rgb($colour1);
        $rgb2 = self::rgb($colour2);
        $mix = '#';
        for ($i = 0; $i < 3; $i++) {
            $mix .= sprintf('%02x', (int) round(($rgb1[$i] * $weight + $rgb2[$i] * (100 - $weight)) / 100));
        }
        return $mix;
    }

    /**
     * The relative luminance of a colour, as defined by WCAG 2.2.
     *
     * @param string $colour A colour (#rrggbb).
     * @return float From 0 (black) to 1 (white).
     */
    protected static function luminance(string $colour): float {
        $channels = array_map(function (int $value): float {
            $value /= 255;
            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, self::rgb($colour));
        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }

    /**
     * The red, green and blue values of a colour.
     *
     * @param string $colour A colour (#rrggbb).
     * @return int[] Red, green and blue, from 0 to 255.
     */
    protected static function rgb(string $colour): array {
        return array_map('hexdec', str_split(ltrim($colour, '#'), 2));
    }
}
