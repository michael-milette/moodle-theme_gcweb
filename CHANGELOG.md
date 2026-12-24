# Changelog

All notable changes to the GCWeb theme for Moodle LMS (`theme_gcweb`) are documented in this file.

## Moodle 5.3 LTS upgrade (version 2026122401)

### Added

- **Colour schemes (`theme_gcweb/colourscheme`):** New General tab setting with three choices:
  - **GCWeb for Applications** (`gcweb`, default): keeps the Government of Canada Web template for applications look.
  - **GC Design System colours** (`gcds`): lighter header, menu (with thick top border, no item dividers, and floating card dropdowns), account buttons (**My profile**, **Sign out**, **Sign in**, **Register**) placed on the right below the navigation line, and white course index while keeping GCWeb layout and WET compatibility.
  - **Custom colours** (`custom`): 4 colour pickers (site name band, menu band, course index, and accent) with automatic WCAG 2.2 AA (>= 4.5:1) text colour selection and save-time validation for the accent colour.
- **Experimental colour mode settings (General tab):** Added an **Experimental** section at the end of GCWeb's General tab mirroring Boost's `enablecolourmodes` and `defaultcolourmode` settings so admins can configure colour modes directly in GCWeb.
- **URL mode switching for testing (`classes/local/url_mode.php`):** When Moodle's `allowthemechangeonurl` setting is enabled, accepts `?subtheme=gcweb|gcds|custom` (invalid falls back to `gcweb`) and `?colour=light|dark|auto|off` (`off` or invalid values delete the cookie and revert to the site's database settings), saving per-user session cookies (`theme_gcweb_subtheme` and `theme_gcweb_colour`) without modifying database settings.
- **Interim dark mode (`scss/gcweb/_dark.scss`):** Works with Moodle 5.3 Boost's experimental colour modes (`theme_boost | enablecolourmodes`). Adds Boost's light/dark/system switcher to the GCWeb application bar, swaps to white dark-mode Government of Canada signature and Canada wordmark SVGs (`pix/sig-dark-*.svg`, `pix/wmms-dark.svg`), and defines all dark `--gcweb-*` custom properties in one `$gcweb-colors-dark` map so official GC Design System dark tokens can be plugged in once published.
- **Configurable Reports shortcut:** Automatically adds a **Configurable Reports** link under **Site administration > Reports** when `block_configurable_reports` is installed and enabled.
- **Built-in "Report a problem on this page" submission:** Previously, the button worked when a custom URL was entered in theme settings, but the built-in form never sent reports. The built-in form now submits through Moodle's router (`/theme_gcweb/report-problem`, with automatic `/r.php` fallback when the router is not configured), routes course content reports to the first matching Teacher/Manager group with `theme/gcweb:receiveproblemreports` (and other reports to site support or site admins), rate-limits to 10 reports per hour, and redirects signed-out visitors to Moodle's Contact site support page.
- **Alternate logos (Header tab):** New `alternatelogoen`, `alternatelogofr`, `alternatelogonameen`, and `alternatelogonamefr` settings for internal/intranet sites to replace the Government of Canada signature with bilingual departmental logos (up to 40px tall, SVG recommended) and accessible screen-reader names.
- **Navigation and layout settings:**
  - `primarynavitems` (Header tab) to choose which Moodle-generated items appear in the main menu.
  - `mainmenumore` (Header tab) to group overflowing main menu items into a "More" dropdown.
  - `breadcrumbhome` and `breadcrumbcurrentpage` (Header tab) for Canada.ca-style breadcrumbs (site name first, current page omitted by default).
  - `homesecondarynav` (Frontpage tab) to control who sees secondary navigation on the Home page.
  - `unaddableblocks` (General tab), matching Boost's default (`navigation,settings,course_list`).
- **Footer settings:** New `servicesandsupporturl` and `footershowsupportlink` settings; `footershowmoodlelogo` renamed to "Moodle branding" and now controls "Powered by Moodle" on every page.
- **GCWeb maintenance and 404 pages:** Custom bilingual GCWeb maintenance layout (`classes/output/maintenance.php`) for maintenance mode and upgrades, and a custom GCWeb "Page not found" controller (`classes/local/page_not_found_controller.php`) returning HTTP 404 in the user's language (works with Moodle's router, `/error/index.php`, and legacy `/theme/gcweb/layout/404.php`).
- **Self-hosted fonts:** Serves Lato, Noto Sans, and Noto Sans Canadian Aboriginal (Indigenous syllabics such as Inuktitut and Cree) directly from the site instead of Google Fonts.
- **Course summary shortening:** Replaced the on/off summary checkbox with `cardsummary` options (None, Short 4 lines, Medium 8 lines, Full length) with an accessible "Show more" toggle (`theme_gcweb/card_summary`).
- **French language pack:** Added all 59 missing French strings, filled blank descriptions, fixed mistranslations/typos, and sorted both `lang/en/theme_gcweb.php` and `lang/fr/theme_gcweb.php` alphabetically.

### Changed

- **Moodle 5.3 LTS target:** Upgraded from Moodle 3.9–3.11 to Moodle 5.3 LTS (PHP 8.3 and 8.4).
- **Theme name and wording:** Renamed plugin display name to "GCWeb"; standardized buttons and settings on Canada.ca wording ("Sign in", "Sign out", "Register", "My profile" / "Se connecter", "Se déconnecter", "S'inscrire", "Mon profil").
- **Settings tab organization:** Reorganized into General, Advanced, Frontpage, Course lists, Profile, Header, Alerts, Footer, Sign in, Style guide, and About; moved colour options to the bottom of the General tab.
- **Header, drawers, and course index:**
  - Full-height left course index (`#26374A` in default scheme) and collapsible right blocks column with sticky margin toggle buttons on screens >= 768px.
  - Moved Moodle's "Edit mode" switch into the application bar; icon-only compact controls on medium screens (< 1200px) with tooltips; plugin icons now visible on phones.
  - Aligned site name, main menu, breadcrumbs, page title, content, Report a problem button, and Date modified to one left edge (`--gcweb-page-inset`).
  - Fixed-width mobile menu panel so long items wrap and never cover the Canada flag.
  - Main menu bar (`#wb-sm`) is omitted when both primary navigation and the custom menu are empty.
- **Typography and headings:** 16px base body text in `rem`, modular heading scale, short GC Design System red bar under `<h1>`, single page-specific `<h1>` per page with duplicate `<h2>` headings suppressed, and single `<main>` landmark.
- **Login page:** Left-aligned 500px form supporting Moodle 5.3 features (password visibility toggle, reCAPTCHA, Cookies notice dialogue, identity provider buttons, "Display manual login form", and `?local=1` session override to show the manual login form).
- **Course cards:** Steady 300–390px responsive grid sizing across Home, categories, Dashboard, and My courses; applied "Course image aspect ratio" consistently; switched My courses to the GCWeb layout.
- **Icons:** Removed 134 unused 3.x icon images (now Font Awesome) and updated the remaining 51 image icons to Moodle 5.3 versions, with darker copies of 14 icons to reach >= 4.5:1 contrast.
- **Site type indicator:** Changed "Experimental" top border from black to yellow (`#FFE601`).

### Fixed

- **Course list performance:** Reused preloaded `core_course_list_element` objects in `course_renderer::view_available_courses()`, loaded `enablecompletion` in one query only on the front page for signed-in users, removed duplicate `get_course_progress_percentage()` calls, and bulk-loaded course tags with `core_tag_tag::get_items_tags()`.
- **Long main menu dropdowns:** Removed WET's 1000px `max-height` clip on `.wb-menu .sm.open` so long menus (such as Site administration) remain reachable.
- **Filters and settings:** Fixed "Filter courses by language", "Pre-breadcrumbs", "Show profile section" checkboxes, valid default (`1`) for `courselistlayout`, preserving `&` in custom Report a problem URLs, preserving `version` on settings reset, and preserving existing settings if the `init` flag is missing.
- **Security:** Escaped user-entered names in page headings, gated other users' names in headings behind `\core\user::can_view_profile()`, removed `noclean` from course summaries in course lists, and stripped tags in `<title>`.
- **Accessibility and UI fixes:** WCAG AA contrast for links (`#284162` light / `#7ab8ff` dark), visited links (`#c6a0f6` dark), status/info/danger badges, and keyboard focus rings; fixed sticky form buttons covered by the footer; fixed "Expand all" / "Collapse all" on course pages; fixed alert icon positions in tables and dismissible alerts; fixed Bootstrap 3 `.row` clearfix misalignment; fixed collapsible section heading alignment; fixed bold Text and media areas; fixed Participants role dropdown clipping and letter-filter gaps; fixed header/menu gaps at scaled widths (e.g., 150%); fixed favicon on all pages including maintenance.

### Removed

- Removed `framework/settings.php`, `pix/noimg.png`, `style/wet-boew-moodle.css`, IE detection alert/settings, IE8 footer script, `enable_dock`, unused template keys (`links`, `searchsettings`), legacy `.coursecardview` body class/styles, and unused language strings (`topicsmenu`, `signoninfo`, `signedinas`).
- Retired obsolete 3.x settings (deleted automatically on upgrade): "MoodleNet profile ID", "Hide local login" (migrated to Moodle's "Display manual login form"), "Wrap recently accessed courses list", "Columns" and "Scroll" course list options, and the Nav Drawer tab ("Show nav drawer to students" moved to General as "Show course index to students").

### Technical & Developer Notes

- **SCSS pipeline:** Converted `style/wet-boew-moodle.css` to 25 modular SCSS partials under `scss/gcweb/` compiled through Moodle's standard Boost SCSS pipeline. All theme colours are `!default` `$gcweb-*` variables exposed as `--gcweb-*` custom properties (including `$gcweb-content-bg` for `#region-main`), supporting RTL flipping and "Raw initial SCSS" / "Raw SCSS" overrides.
- **Safe upgrade from `2022040100`:** `db/upgrade.php` comments out any saved 3.x "Raw initial SCSS" or "Raw SCSS" that fails to compile on Moodle 5.3 / Bootstrap 5 instead of breaking theme CSS.
- **Layout landmark:** The main content container uses `[data-region="gcweb-main-content"]` rather than a duplicate `[role="main"]`.
- **Coding standards and tests:** Fixed 349 `phpcs --standard=moodle` errors and warnings across 10 files; added PHPUnit test coverage across renderers, navigation, colour schemes, SCSS compilation/contrast, hooks, settings, upgrade, maintenance, 404, and problem reports (verified on PHP 8.3 and 8.4).

---

## Previous releases (Moodle 3.9 – 3.11)

- Completed initial development and specification design.
- Added compatibility with Moodle LMS 3.9, 3.10, and 3.11.
- Added support for H5P activity content types and the H5P Content Bank.
- Fixed display issues on the Dashboard, Feedback activity, page footer, and mobile menu.
- Addressed reported accessibility issues.
- Dropped support for Internet Explorer (IE) 11 and added an alert message for IE users.
