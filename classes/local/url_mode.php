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
 * Per-user subtheme and colour mode overrides via URL parameters and cookies.
 *
 * Active only when Moodle's "Allow theme changes in the URL" ($CFG->allowthemechangeonurl)
 * setting is enabled. Overrides are stored in session cookies for the current user and never
 * modify database settings.
 *
 * Supported URL parameters:
 * - subtheme: gcweb, gcds, custom (any invalid value defaults to gcweb).
 * - colour: light, dark, auto, off (any invalid value defaults to off).
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @author    Michael Milette
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class url_mode {
    /** @var string Cookie storing the per-user subtheme override. */
    public const COOKIE_SUBTHEME = 'theme_gcweb_subtheme';

    /** @var string Cookie storing the per-user colour mode override. */
    public const COOKIE_COLOUR = 'theme_gcweb_colour';

    /** @var string Colour override value that disables colour modes for the current user. */
    public const COLOUR_OFF = 'off';

    /** @var string[] Valid subtheme override values. */
    public const VALID_SUBTHEMES = [
        colour_scheme::GCWEB,
        colour_scheme::GCDS,
        colour_scheme::CUSTOM,
    ];

    /** @var string[] Valid colour mode override values. */
    public const VALID_COLOURS = [
        \theme_boost\colour_mode::LIGHT,
        \theme_boost\colour_mode::DARK,
        \theme_boost\colour_mode::AUTO,
        self::COLOUR_OFF,
    ];

    /**
     * Whether URL/cookie mode overrides are enabled by Moodle's allowthemechangeonurl setting.
     *
     * @return bool
     */
    public static function is_enabled(): bool {
        global $CFG;
        return !empty($CFG->allowthemechangeonurl);
    }

    /**
     * Read optional subtheme and colour URL parameters and save them as cookies.
     *
     * Reads $_GET directly (matching Moodle's lib/setup.php handling of ?theme=) so POST
     * parameters cannot trigger overrides.
     */
    public static function process_request(): void {
        if (!self::is_enabled()) {
            return;
        }

        if (array_key_exists('subtheme', $_GET)) {
            $subtheme = self::normalise_subtheme($_GET['subtheme']);
            self::write_cookie(self::COOKIE_SUBTHEME, $subtheme);
        }

        if (array_key_exists('colour', $_GET)) {
            $colour = self::normalise_colour($_GET['colour']);
            if ($colour === self::COLOUR_OFF) {
                self::delete_cookie(self::COOKIE_COLOUR);
            } else {
                self::write_cookie(self::COOKIE_COLOUR, $colour);
            }
        }
    }

    /**
     * Normalise a subtheme parameter value. Invalid values fall back to gcweb.
     *
     * @param mixed $value Raw value from query string or cookie.
     * @return string One of VALID_SUBTHEMES.
     */
    public static function normalise_subtheme(mixed $value): string {
        if (is_string($value)) {
            $value = strtolower(trim($value));
            if (in_array($value, self::VALID_SUBTHEMES, true)) {
                return $value;
            }
        }
        return colour_scheme::GCWEB;
    }

    /**
     * Normalise a colour parameter value. Invalid values fall back to off.
     *
     * @param mixed $value Raw value from query string or cookie.
     * @return string One of VALID_COLOURS.
     */
    public static function normalise_colour(mixed $value): string {
        if (is_string($value)) {
            $value = strtolower(trim($value));
            if (in_array($value, self::VALID_COLOURS, true)) {
                return $value;
            }
        }
        return self::COLOUR_OFF;
    }

    /**
     * The active per-user subtheme cookie override, or null if none applies.
     *
     * @return string|null
     */
    public static function get_subtheme_override(): ?string {
        if (!self::is_enabled() || !array_key_exists(self::COOKIE_SUBTHEME, $_COOKIE)) {
            return null;
        }
        return self::normalise_subtheme($_COOKIE[self::COOKIE_SUBTHEME]);
    }

    /**
     * The active subtheme for the current user: cookie override if active, else the theme setting.
     *
     * @param \stdClass|null $settings Theme settings object, or null to read from config.
     * @return string One of VALID_SUBTHEMES.
     */
    public static function get_active_subtheme(?\stdClass $settings = null): string {
        $override = self::get_subtheme_override();
        if ($override !== null) {
            return $override;
        }
        $scheme = $settings !== null
            ? ($settings->colourscheme ?? null)
            : get_config('theme_gcweb', 'colourscheme');
        return self::normalise_subtheme($scheme);
    }

    /**
     * The active per-user colour mode cookie override, or null if none applies.
     *
     * @return string|null One of light, dark or auto, or null when no override is active.
     */
    public static function get_colour_override(): ?string {
        if (!self::is_enabled() || !array_key_exists(self::COOKIE_COLOUR, $_COOKIE)) {
            return null;
        }
        $colour = self::normalise_colour($_COOKIE[self::COOKIE_COLOUR]);
        return $colour === self::COLOUR_OFF ? null : $colour;
    }

    /**
     * Store a cookie for the current browser session and mirror it into $_COOKIE for this request.
     *
     * @param string $name Cookie name.
     * @param string $value Cookie value.
     */
    protected static function write_cookie(string $name, string $value): void {
        global $CFG;

        $_COOKIE[$name] = $value;
        if (!headers_sent()) {
            setcookie($name, $value, [
                'expires' => 0,
                'path' => $CFG->sessioncookiepath ?? '/',
                'domain' => $CFG->sessioncookiedomain ?? '',
                'secure' => is_moodle_cookie_secure(),
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }
    }

    /**
     * Delete a cookie from the browser and remove it from $_COOKIE for this request.
     *
     * @param string $name Cookie name.
     */
    protected static function delete_cookie(string $name): void {
        global $CFG;

        unset($_COOKIE[$name]);
        if (!headers_sent()) {
            setcookie($name, '', [
                'expires' => time() - DAYSECS,
                'path' => $CFG->sessioncookiepath ?? '/',
                'domain' => $CFG->sessioncookiedomain ?? '',
                'secure' => is_moodle_cookie_secure(),
                'httponly' => false,
                'samesite' => 'Lax',
            ]);
        }
    }
}
