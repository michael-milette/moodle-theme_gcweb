<img src="pix/logo.png" align="right">

GCWeb theme for Moodle LMS
==========================

![PHP](https://img.shields.io/badge/PHP-v8.3%20to%20v8.4-blue.svg)
![Moodle](https://img.shields.io/badge/Moodle-v5.3-orange.svg)
[![GitHub Issues](https://img.shields.io/github/issues/michael-milette/moodle-theme_gcweb.svg)](https://github.com/michael-milette/moodle-theme_gcweb/issues)
[![Contributions welcome](https://img.shields.io/badge/contributions-welcome-green.svg)](#contributing)
[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](#license)

![Screenshot GCWeb 5.0](https://github.com/michael-milette/moodle-theme_gcweb/raw/master/pix/screenshot.png?raw=true)

# Table of Contents

- [GCWeb theme for Moodle LMS](#gcweb-theme-for-moodle-lms)
- [Table of Contents](#table-of-contents)
- [Basic Overview](#basic-overview)
- [Requirements](#requirements)
- [Download GCWeb for Moodle LMS](#download-gcweb-for-moodle-lms)
- [Installation](#installation)
  - [What is Moodle LMS?](#what-is-moodle-lms)
  - [What is the GCWeb project?](#what-is-the-gcweb-project)
  - [Features](#features)
  - [What's new?](#whats-new)
    - [Look, feel and colour options](#look-feel-and-colour-options)
    - [Navigation, layout and course pages](#navigation-layout-and-course-pages)
    - [Course lists](#course-lists)
    - [Report a problem, sign-in and special pages](#report-a-problem-sign-in-and-special-pages)
    - [Site administration and settings](#site-administration-and-settings)
    - [Accessibility and display fixes](#accessibility-and-display-fixes)
    - [TODO list](#todo-list)
  - [Interested in this project?](#interested-in-this-project)
  - [Why should I contribute?](#why-should-i-contribute)
  - [System Requirements](#system-requirements)
  - [Documentation](#documentation)
  - [Have Ideas? Need support? Reporting a bug?](#have-ideas-need-support-reporting-a-bug)
  - [Acknowledgements](#acknowledgements)
  - [FAQ](#faq)
    - [How do I add text in Inuktitut, Cree or another language written in syllabics?](#how-do-i-add-text-in-inuktitut-cree-or-another-language-written-in-syllabics)
    - [Why doesn't my colour scheme or custom colour show up?](#why-doesnt-my-colour-scheme-or-custom-colour-show-up)
    - [Where do "Report a problem on this page" reports go?](#where-do-report-a-problem-on-this-page-reports-go)
      - [Good to know](#good-to-know)
    - [How do I get rid of the "Reactive instances: This page has no reactive instances." message in the footer?](#how-do-i-get-rid-of-the-reactive-instances-this-page-has-no-reactive-instances-message-in-the-footer)
    - [How do I remove the "Data retention summary" link from the footer?](#how-do-i-remove-the-data-retention-summary-link-from-the-footer)
    - [How do I remove the "Get the mobile app" link from the footer?](#how-do-i-remove-the-get-the-mobile-app-link-from-the-footer)
  - [Limitations](#limitations)
  - [License](#license)
  - [Further information](#further-information)

# Basic Overview

The GCWeb for Moodle LMS theme is a responsive theme that is based on the [Web Experience Toolkit (WET)](https://github.com/wet-boew/wet-boew), [GC Design System](https://design-system.canada.ca/en/), [CDTS GCWeb for Applications](https://cdts.service.canada.ca/app/cls/WET/gcweb/v5_1_1/cdts/samples/).

GCWeb features:

[To Do]

[(Back to top)](#table-of-contents)

# Requirements

This theme requires Moodle LMS 5.3 LTS only from <https://moodle.org/>.

[(Back to top)](#table-of-contents)

# Download GCWeb for Moodle LMS

The most recent version can be found at:
<https://github.com/michael-milette/moodle-theme_gcweb>

[(Back to top)](#table-of-contents)

# Installation

Ensure you have the supported version of Moodle LMS as stated above in [Requirements](#requirements). This is necessary as the theme relies on underlying core code.

Install the theme, like any other theme, to the following folder:

    /theme/gcweb

See <https://docs.moodle.org/en/Installing_plugins> for details on installing Moodle plugins.

To activate the theme, navigate to **Site Administration > Appearance > Themes (section) > Theme selector**. Locate the GCWeb theme and click the associated **Use Theme** button.

[(Back to top)](#table-of-contents)

## What is Moodle LMS?

If you are familiar with Content Management Systems (CMS) like WordPress™, Drupal™ or Joomla™, Moodle™ LMS is similar except that it is specifically designed to support education through online and in-class e-learning activities.

One of the most popular Free Open Source Software (FOSS) Learning Management Systems (LMS) in the world, Moodle LMS is a web-based application designed for those who would rather spend their time, money and efforts on developing effective e-learning courses instead of perpetual expensive monthly or yearly software licenses costing tens or even hundreds of thousands of dollars. High priorities of the Moodle project team include things like accessibility, support for multiple languages and security.

## What is the GCWeb project?

The purpose of the GCWeb project on GitHub is to create an open source theme for Moodle LMS software based on version 5.1.1 of the award winning WET-BOEW framework. The initial launch featured the Government of Canada's GCWeb theme on Moodle LMS 3.9 LTS. It now support Moodle 5.3 LTS. Working towards WCAG 2.2 Level AA compliance is a high priority for this project. The theme features many configurable settings for Moodle LMS administrators.

By using this theme, departments and agencies in the Government of Canada can focus their limited educational/training budgets on delivering engaging, interactive and effective sustainable educational/e-learning content instead of expensive and never ending software licenses.

## Features

- Based on the Government of Canada standard GCWeb 5.1.1 for Applications.
- Compatible with Moodle LMS 5.3. There is also an older unsupported release available for Moodle LMS 3.9, 3.10 and 3.11.
- Supports Multi-language sites.
- Highly configurable theme settings (over 85 theme settings).
- Configurable course listings (thousands of potential variations).
- Show a hidden manual login form with `?local=1` (useful for sites integrated with OAuth2 or SAML SSO).
- Display only the desired user profile fields and hide the rest.
- Configurable page header and footer.
- Display alert/notification messages site-wide in 4 different styles.

## What's new?

This release upgrades the GCWeb theme to **Moodle 5.3 LTS** and brings new colour options, faster course lists, improved accessibility, and a working built-in "Report a problem on this page" form.

### Look, feel and colour options

- **New colour schemes (General tab):** Choose between **GCWeb for Applications** (default — keeps the existing look on upgrade), **GC Design System colours** (a lighter look with white header/menu bands, floating dropdown menus, and a white course index while keeping WET compatibility), or **Custom colours** (pick 4 colours for an intranet with automatic accessible text contrast).
- **Interim dark mode:** Controlled from the **Experimental** section at the bottom of the GCWeb **General** tab (or Boost's **Experimental** tab). When enabled, signed-in users get a light/dark/system switcher in the top bar. Dark colours live in one file so official GC Design System dark colours can be plugged in once published.
- **URL switching for testing:** When Moodle's **Allow theme changes in the URL** (`allowthemechangeonurl`) setting is enabled, you can switch modes for your current browser session using `?subtheme=gcweb|gcds|custom` (invalid values default to `gcweb`) and `?colour=light|dark|auto|off` (`off` or invalid values delete the cookie and revert to the site's database settings). Selections are saved in cookies and do not modify database settings.
- **Modernized typography and icons:** Uses 16 px base text (in `rem` so browser text-size preferences work), a clean heading scale with a short GC Design System red underline on main headings, and updated Moodle 5.3 icons (with darker high-contrast copies where needed).
- **Self-hosted fonts:** Lato, Noto Sans, and Noto Sans Canadian Aboriginal (supporting Indigenous syllabics such as Inuktitut and Cree) are served directly from your Moodle site so pages look the same offline and behind firewalls.
- **Updated branding and wording:** The theme is now named **GCWeb** in Moodle, uses Canada.ca button wording (*Sign in*, *Sign out*, *Register* / *Se connecter*, *Se déconnecter*, *S'inscrire*), and keeps leading zeros in dates (for example `2022-10-05`, configurable via `$CFG->nofixday = false;` in `config.php`).

### Navigation, layout and course pages

- **Course index and collapsible blocks:** Course pages have a full-height left course index and a collapsible right blocks column. On larger screens, their toggle buttons stay in the margins while you scroll so you can open or close them from anywhere on a long page.
- **Edit mode in the top bar:** Moodle's **Edit mode** switch now sits in the application bar (replacing the old "Turn editing on/off" and "Customise this page" buttons). On narrower screens, header buttons compact to icons with tooltips, and notification/message icons now appear on phones too.
- **Improved main menu:** Long dropdown menus (such as Site administration) are no longer cut off, overflowing items can automatically group into a **More** menu (Header tab), and administrators can choose which Moodle-added items appear in the main menu. The mobile menu uses a fixed width so it never covers the Canada flag.
- **Better breadcrumbs and page headings:** Full breadcrumb trails are restored across all pages, **Pre-breadcrumbs** now work, and two new Header tab settings let you choose the first breadcrumb and whether to show the current page (Canada.ca style by default). Every page shows its own clear `H1` heading without repeating the site name or duplicating headings below it.
- **Home page navigation control:** A new **Home page navigation** setting (Frontpage tab) lets you choose who sees the secondary navigation bar on the Home page (default: only when Edit mode is on).

### Course lists

- **Steady, responsive course cards:** Cards stay a consistent size (about 300–390 px wide) across the Home page, categories, Dashboard, and My courses, showing more cards per row on wider screens.
- **Shortened summaries with "Show more":** Long course summaries can be shortened to 4 or 8 lines with an accessible **Show more** button (Course lists tab).
- **Working language filter and faster loading:** **Filter courses by language** works across the Home page, All courses, categories, and search results. Course lists now reuse Moodle's preloaded course data and load tags in one query for faster pages.
- **Safer summaries:** Course summaries in course lists are cleaned like core Moodle course lists.

### Report a problem, sign-in and special pages

- **Working built-in "Report a problem on this page" form:** Previously, the button worked when a custom URL was entered in theme settings, but the built-in form did not send reports. Now the built-in form routes course content issues to the course's teachers or managers and other issues to site support (up to 10 reports per hour per user; signed-out visitors go to Moodle's Contact site support page). Both the form and the custom 404 page work with or without Moodle's router configured. See [Where do "Report a problem on this page" reports go?](#where-do-report-a-problem-on-this-page-reports-go) in the FAQ.
- **Moodle 5.3 sign-in support:** Supports the password visibility toggle, reCAPTCHA, Cookies notice dialogue, identity provider buttons, and Moodle's **Display manual login form** setting (replacing the old "Hide local login" theme setting). When the manual login form is hidden, administrators can still show it for their browser session by adding `?local=1` to the login URL (combinable with `loginredirect=0`, `saml=off`, or `noredirect=1`).
- **GCWeb maintenance and 404 pages:** Maintenance mode shows a bilingual side-by-side GCWeb maintenance page, and missing pages show a bilingual GCWeb "Page not found" page (HTTP 404) with Moodle's support contact form.

### Site administration and settings

- **Reorganized settings tabs:** Settings are grouped into General, Advanced, Frontpage, Course lists, Profile, Header, Alerts, Footer, Sign in, Style guide, and About. Existing saved settings are preserved on upgrade, and obsolete Moodle 3.x settings (such as IE11 alerts, MoodleNet profile ID, and the old Nav Drawer tab) are cleaned up automatically.
- **Alternate departmental logos (Header tab):** Internal/intranet sites can upload bilingual English and French logos (SVG recommended) with accessible organization names for screen readers.
- **Footer link controls (Footer tab):** New settings control the **Services and support** link (admins only) and **Contact site support** link, and **Moodle branding** controls "Powered by Moodle" across the site. Empty footers automatically omit the dark blue band.
- **Profile section hiding and full French translation:** All **Show profile section** settings now work on the Edit profile page, and the French language pack has been updated so all theme settings and messages are translated.
- **Safe SCSS upgrades:** Theme styles now compile through Moodle's standard SCSS pipeline (with `$gcweb-*` variables and `--gcweb-*` custom properties). If saved 3.x custom SCSS fails to compile during upgrade, the upgrade comments it out with a note instead of breaking site styles.

### Accessibility and display fixes

- **WCAG 2.2 contrast and keyboard support:** Improved contrast on links, visited links, status/info/danger badges, and focus rings; fixed sticky form buttons being covered by the footer; restored a single main landmark for screen readers; and fixed header/menu gaps when zoomed or scaled (for example at 150%).
- **Moodle 5.3 layout fixes:** Fixed "Expand all" / "Collapse all" on course pages, alert icon placement in tables and dismissible notices, collapsible section heading alignment, Participants role dropdown clipping, and bold text in Text and media areas.

For the full technical changelog and developer notes, see [CHANGELOG.md](CHANGELOG.md).

### TODO list

- Ongoing quality assurance and WCAG 2.2 Level A and AA testing.
- One-step upgrade testing from Moodle 3.9/3.11 settings (`2022040100`).
- WET-BOEW widget compatibility audit and content audit tool.
- Prepare for the next LTS release (Moodle LMS 6.3 LTS).

## Interested in this project?

Let us know by [dropping us a note](https://github.com/michael-milette/moodle-theme_gcweb/issues/1). We believe in creating sustainable solutions for our clients by developing strong peer e-learning communities.

We are looking for volunteers and financial support to continue development, functional testing, language testing, accessibility testing and RTL testing.

We would especially love to hear from you if you are:

- Currently or planning on using Moodle LMS within the Government of Canada or in the private sector;
- A developer with Moodle LMS (or extensive PHP) experience who might like to contribute to this project.

Ideas, suggestions or code to share? Please [create a new separate issue](https://github.com/michael-milette/moodle-theme_gcweb/issues/) for each one.

## Why should I contribute?

There is a wasteful situation going on in this world, the duplication of time, money and effort. This is severely limiting creativity, innovation and evolution each time someone has to re-create the wheel.

By contributing your ideas, you may see them get implemented and supported in future releases. Contributed code has a chance of being integrated into future releases of GCWeb as well. Together with the modular nature of Moodle LMS, this makes it a lot easier to upgrade when new releases of GCWeb and Moodle LMS become available.

If you are part of Government, education or other large corporations, you can save money by avoiding duplicate spending on development to achieve similar results. As an individual developer, you also get recognition for your contribution efforts.

## System Requirements

For accessibility reasons, this release of GCWeb for Moodle LMS is only compatible with [Moodle LMS 5.3 LTS](https://docs.moodle.org/dev/Moodle_5.3_release_notes#Server_requirements). It has the same Web server, database and web browser requirements which can be found on Moodle.org. Support for other newer versions of Moodle LMS may be added at a later date depending on the level of financial support.

These specifications and requirements may change.

## Documentation

Any provided documentation will eventually be available in [the project's Wiki](https://github.com/michael-milette/moodle-theme_gcweb/wiki). This will include:

- Changelog
- Installation
- Theme configuration
- Updating GCWeb
- Uninstallation

## Have Ideas? Need support? Reporting a bug?

To propose ideas, report a bug or request support, please [create individual](https://github.com/michael-milette/moodle-theme_gcweb/issues). Keep in mind that support for this project is provided on a voluntary basis and is therefore limited by availability and willingness of volunteers to contribute their time and effort. We are open to, encourage and appreciate pull requests and support in responding to people's questions.

## Acknowledgements

This project is made possible through the combined efforts of many people including:

- Project Author/Lead Developer, @michaelmilette with support of [TNG Consulting Inc.](https://www.tngconsulting.ca/)
- Government of Canada - the Department of Innovation, Science and Economic Development Canada
- Government of Canada - the Department of Indigenous Services Canada
- Other [project contributors](https://github.com/michael-milette/moodle-theme_gcweb/graphs/contributors)

It is also made possible thanks to the efforts of hundreds of contributors to related open source projects including:

- [WET-BOEW framework project](https://github.com/wet-boew/wet-boew/)
- [Moodle](https://www.moodle.org/)

If you would like to contribute your time, effort or contribute financially to this project in order to accelerate its development, please contact @michaelmilette.

The working examples demo site and the space on GitHub for the GCWeb project software is sponsored and maintained by TNG Consulting Inc.

## FAQ

### How do I add text in Inuktitut, Cree or another language written in syllabics?

The theme includes the Noto Sans Canadian Aboriginal font, so text written in Canadian Aboriginal Syllabics (for example ᐃᓄᒃᑎᑐᑦ, Inuktitut) displays correctly on every device, even offline. Browsers only download the font when a page contains syllabics.

Moodle does not provide a way to type syllabics. Use one of these:

- **A keyboard layout on your computer or phone.** Windows, macOS, Android and iOS can add an Inuktitut (syllabics) keyboard in their language settings. Keyboards for Cree, Ojibwe and other languages are available from community sources.
- **Copy and paste** the text into the editor, for example from a translator's document.

Then **mark the language** of the text so screen readers pronounce it correctly. WCAG 2.2 success criterion 3.1.2 (Language of Parts) requires this. Either:

- In the editor's **Source code** view, wrap the text in a tag with a `lang` attribute, for example `<span lang="iu">ᐃᓄᒃᑎᑐᑦ</span>`. Use `iu` for Inuktitut, `cr` for Cree and `oj` for Ojibwe. Use `<p lang="iu">` for a whole paragraph.
- Or, if the [FilterCodes](https://moodle.org/plugins/filter_filtercodes) filter is installed and enabled, type `{langx iu}ᐃᓄᒃᑎᑐᑦ{/langx}`. It becomes `<span lang="iu">ᐃᓄᒃᑎᑐᑦ</span>` when the page is displayed. It is for text inside a paragraph, not for whole paragraphs.

To use Moodle's own interface in one of these languages, see [Language packs](https://docs.moodle.org/en/Language_packs) in the Moodle documentation to find out which packs are available and how complete they are.

### Why doesn't my colour scheme or custom colour show up?

Colours set in the "Raw initial SCSS" setting on the Advanced tab override the colour scheme. For example, `$gcweb-primary: #26374a;` there wins over the accent colour of every scheme. Remove the variable from "Raw initial SCSS" to use the colour scheme, then purge Moodle's caches if the page still looks the same.

### Where do "Report a problem on this page" reports go?

The button appears when **Show Report a problem on this page button** is turned on (**Site administration > Appearance > GCWeb**, Footer tab). If you enter a web address in the **Report a problem URL** setting, the button simply opens that page for everyone instead of using the built-in form.

Otherwise, a content problem inside a course goes to **one** group: the closest teachers, or if there are none, the closest managers. Everything else goes to site support.

| Who is reporting | Where the report goes |
| --- | --- |
| Someone who is not signed in | Moodle's own **Contact site support** page, which sends to the support email address (or the main site administrator if none is set). The button is hidden from visitors if **Support availability** (**Site administration > Server > Support contact**) does not allow them to use it. |
| A signed-in user reporting **"Something is broken"** | Site support. |
| A signed-in user reporting a **content problem outside a course** (home page, dashboard, profile, etc.) | Site support. |
| A signed-in user reporting a **content problem inside a course or activity** | The first group found, in this order: 1. course teachers, 2. category teachers, 3. course managers, 4. category managers, 5. site managers, 6. site support. If the person cannot access the course they report on, it goes straight to site support. |

```mermaid
flowchart TD
    A([Someone reports a problem on a page]) --> B{Are they<br>signed in?}
    B -- No --> G([Moodle's own<br>Contact site support form])
    B -- Yes --> C{What kind<br>of problem?}
    C -- Something is broken --> S
    C -- A content problem --> D{Is the page<br>inside a course?}
    D -- No --> S
    D -- Yes --> T1{Course has<br>teachers?}
    T1 -- Yes --> R1([Course teachers])
    T1 -- No --> T2{Category has<br>teachers?}
    T2 -- Yes --> R2([Category teachers])
    T2 -- No --> T3{Course has<br>managers?}
    T3 -- Yes --> R3([Course managers])
    T3 -- No --> T4{Category has<br>managers?}
    T4 -- Yes --> R4([Category managers])
    T4 -- No --> T5{Site has<br>managers?}
    T5 -- No --> S
    T5 -- Yes --> R5([Site managers])
    S{{Site support}} --> H{Is a support email<br>address set?}
    H -- Yes --> SE([Support email address])
    H -- No --> AD([All site administrators])
    G --> GH{Is a support email<br>address set?}
    GH -- Yes --> GSE([Support email address])
    GH -- No --> MA([Main site administrator])

    classDef person fill:#e6f2e6,stroke:#2b8000,color:#000
    classDef question fill:#eef3fa,stroke:#26374a,color:#000
    classDef support fill:#fff4d6,stroke:#b8860b,color:#000
    class R1,R2,R3,R4,R5,SE,GSE,AD,MA person
    class B,C,D,T1,T2,T3,T4,T5,H,GH question
    class S,G support
```

#### Good to know

- **Content problems** are spelling or grammar mistakes, wrong information, outdated information, and "I can't find what I'm looking for".
- **Category** means the course's own category first, then each parent category above it.
- **Who counts as a teacher or manager:** any role based on the Teacher or Manager archetype that has the **Receive "Report a problem on this page" reports for the course** capability (`theme/gcweb:receiveproblemreports`). Non-editing teachers and people with suspended accounts or suspended enrolments do not receive reports. To stop a role from receiving them, remove the capability in **Site administration > Users > Permissions > Define roles**.
- **Site support** is the **Support email** address (**Site administration > Server > Support contact**), or the support user if `$CFG->supportuserid` is set in `config.php`. If neither is set, all site administrators receive the report (Moodle 5.3 requires a support email address, so this fallback is rare).
- **How reports are delivered:** teachers, managers, site administrators, and the support user receive a Moodle notification (and an email if their notification preferences allow it). The support email address receives an email.
- **Multiple problems checked:** each selected problem goes to the right group, and nobody receives the same report twice.
- **Limits and privacy:** each person can send up to 10 reports per hour. The person reporting does not get a reply, and the form asks them not to include personal information.

### How do I get rid of the "Reactive instances: This page has no reactive instances." message in the footer?

That panel is Moodle's **reactive debug panel**, a tool for developers. Moodle adds it to the page footer, next to the "Purge all caches" link, when both of these are true:

- **Debug messages** is set to **DEVELOPER** (or the user's ID is listed in `$CFG->debugusers` in Moodle's `config.php` file), and
- the user is a site administrator.

Other users never see it. **Display debug messages** does not affect it.

To remove it, go to **Site administration > Development > Debugging** and set **Debug messages** to **NONE** (recommended on production sites) or **NORMAL**. If the setting can't be changed, it is set in Moodle's `config.php` file (`$CFG->debug`). Ask the server administrator to remove or change it, and to remove `$CFG->debugusers` if it is there.

### How do I remove the "Data retention summary" link from the footer?

Moodle adds this link, not the theme. Go to **Site administration > Users > Privacy and policies > Privacy settings** and turn off **Show data retention summary**. This also removes the link from user profiles. Turn it off only if your organisation publishes its data retention information somewhere else, for example in its privacy notice.

### How do I remove the "Get the mobile app" link from the footer?

Moodle adds this link, not the theme. It appears when the site allows the Moodle app. Go to **Site administration > Mobile app > Mobile appearance** and empty the **App download page** field, then save. The link also disappears from user profiles. To point it to your own instructions page instead, enter that page's address. Moodle also hides the link when **Enable web services for mobile devices** (**Site administration > General > Advanced features**) is off, but that stops the Moodle app from working with the site.

## Limitations

- The theme has limited support for WET-BOEW widgets. It has not been tested for compatibility with GC Design System components. To see the current state of WET-BOEW widget compatibility, download and install the [WET-BOEW-GCWeb widgets](https://github.com/michael-milette/wet-boew-moodle-widgets) course in your instance of Moodle LMS configured with a GCWeb theme.
- Accessibility is a high priority for the GCWeb project. However it is not perfect yet.
- This project does not attempt to correct accessibility issues which may exist in Moodle LMS core code. In order to create a site that is WCAG 2.2 Level AA compliant, you may also need to address accessibility issues in Moodle LMS itself. Please consider reporting Moodle LMS core issues in the [Moodle tracker](https://moodle.atlassian.net/jira/projects) - and contribute fixes if you can.
- This theme has not been tested with RTL languages.

## License

Unless otherwise noted, the overall GCWeb project, wiki content, documentation and source code is Copyright © 2016 onwards by [TNG Consulting Inc.](http://www.tngconsulting.ca/) Inc. with parts which may be contributed/copyrighted by others.

Portions of the source code is © His Majesty the King in Right of Canada, as represented by the Minister of Innovation, Science and Economic Development Canada, 2026.

GCWeb for Moodle LMS is provided freely as open source software, can be redistributed and/or modified it under the terms of the [GNU General Public License version 3.0 or later](https://github.com/michael-milette/moodle-theme_gcweb/blob/master/LICENSE.txt).

It is distributed in the hope that it will be useful. However, **there is no warranty**, implied or otherwise, of merchantability or fitness for any purpose. See the GNU General Public License for details.

If for any reason a copy of the GNU General Public License was not included with this project, you can view it online by going to:
<https://www.gnu.org/licenses/gpl-3.0.en.html>

## Further information

For further information regarding the GCWeb project, please contact Michael Milette at [TNG Consulting Inc.](https://www.tngconsulting.ca/contact) or via [LinkedIn](https://www.linkedin.com/in/michaelmilette).
