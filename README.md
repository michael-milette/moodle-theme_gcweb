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
- [Download Trema for Moodle LMS](#download-trema-for-moodle-lms)
- [Installation](#installation)
  - [What is Moodle LMS?](#what-is-moodle-lms)
  - [What is the GCWeb project?](#what-is-the-gcweb-project)
  - [Features](#features)
  - [What's new?](#whats-new)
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

# Download Trema for Moodle LMS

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
- Compatible with Moodle LMS 5.1. There is also an older unsupported release available for Moodle LMS 3.9, 3.10 and 3.11.
- Supports Multi-language sites.
- Highly configurable theme settings (over 85 theme settings).
- Configurable course listings (thousands of potential variations).
- Show a hidden manual login form with `?local=1` (useful for sites integrated with OAuth2 or SAML SSO).
- Display only the desired user profile fields and hide the rest.
- Configurable page header and footer.
- Display alert/notification messages site-wide in 4 different styles.

## What's new?

- The "Report a problem on this page" form now sends reports. Before, it was
  shown but never sent anything. Reports about course content go to the
  course's teachers or managers, and other reports go to site support. People
  who are not signed in are sent to Moodle's "Contact site support" page. See
  [Where do "Report a problem on this page" reports go?](#where-do-report-a-problem-on-this-page-reports-go)
  in the FAQ.
- Existing theme settings are preserved if the initialization flag is missing.
  An explicit reset requires a site administrator and a valid session key.
- The "Show Profile link" and "Show Sign out link" settings now remove those
  links from the user menu, instead of hiding them with CSS.
- The theme's settings and buttons say "Sign in", "Sign out" and "Register"
  ("Se connecter", "Se déconnecter" and "S'inscrire" in French), as on
  Canada.ca. Moodle's own pages keep Moodle's wording.
- Dates on pages that use this theme keep the leading zero on the day (for
  example 2022-10-05), as before. To turn this off, add
  `$CFG->nofixday = false;` to Moodle's `config.php` file.
- The theme is now called "GCWeb" in Moodle (it was "GCWeb for Moodle LMS").
- Removed the "MoodleNet profile ID" profile field setting. Moodle no longer
  has this field. Its saved value is deleted when the theme is upgraded.
- Removed the Internet Explorer (IE) detection alert and its settings.
- The course index is now a full-height panel on the left of the window, in
  dark blue (#26374A) with white text. On large screens the page moves over
  to make room for it. Its links are underlined only when you point to them or
  move to them with the keyboard.
- The course secondary navigation (Course, Settings, Participants and so on)
  now uses the full width of the page.
- As in Moodle, the user menu button shows the user's picture and first name,
  not their full name. The menu is 228 pixels wide (narrower on small phones),
  with more space between items.
- The site name, main menu, breadcrumbs, page title, page content, "Report a
  problem on this page" button and "Date modified" now line up on the same left
  edge.
- Main headings (h1) have a short red bar under them, as in the GC Design
  System, instead of a thin line across the whole page.
- Headings follow a type scale based on the 16 pixel body text: a 1.2 ratio
  scale reduced by 20%, and never smaller than the body text (h1 is about 38
  pixels, h6 is 16 pixels). Small text is about 13 pixels. Page content uses the
  same 16 pixel text as the rest of the page, instead of GCWeb's 20 pixels. Text sizes are in rem, so they follow the
  text size people set in their browser. On phones and tablets, h1 and h2 drop
  one step on the scale.
- The login form is left-aligned with the page heading, has no border and is
  500 pixels wide (full width on phones). The "Log in" button is a normal-size
  button instead of stretching across the form.
- The Register button only appears when visitors can actually sign up: when
  Self registration is turned on in Manage authentication, or when an
  alternate sign-up page is set. Before, it could link to a page that showed
  "Sorry, you may not use this page".
- The login page shows the "Is this your first time here?" box again when an
  administrator has entered login instructions (Instructions, in Manage
  authentication). To hide it, clear the instructions.
- The login page supports the Moodle 5.3 login features while keeping the same
  layout:
  - A "Show password" button, when "Password visibility toggle" is on.
  - reCAPTCHA, when "Enable reCAPTCHA for login" is on. Before, login failed
    when it was turned on.
  - The "Cookies notice" link, which opens the cookies information in a
    dialogue, replaces the cookies help icon.
  - Information messages from Moodle, and a clearer error message.
  - "Log in with ..." buttons for identity providers, and the OAuth2 notice.
  - Moodle's "Display manual login form" setting.
  - The login buttons can't be clicked twice while the form is being sent.
  - When visitors can sign up, "Don't have an account? Sign up" appears under
    the login form. It replaces the "Create new account" button.
  - An "or" line separates the login form from guest access and identity
    providers, and the guest button now reads "Log in as guest".
- The "Remember username" checkbox is gone. As in core Moodle 5.3, the
  username is remembered when "Remember username" is turned on in the site
  settings.
- Following GC Design System guidance, the login fields no longer have
  placeholder text that repeats their labels.
- Pages now have a single main landmark for screen readers. Before, Moodle's
  main content area added a second one inside the page's main element.
  Developers: in the GCWeb layout, the main content area is
  `[data-region="gcweb-main-content"]`, not `[role="main"]`.
- The theme's "Hide local login" setting was removed. Use Moodle's own
  "Display manual login form" setting instead (Site administration > Login >
  Login settings). On upgrade, sites that had "Hide local login" on get
  "Display manual login form" turned off, so the login page looks the same as
  before.
- If the login form is hidden by "Display manual login form", add `?local=1` to the login page address to show it, for example
  `https://example.com/login/index.php?local=1`. This lets administrators
  with manual accounts log in even without command line access. It lasts until
  the browser session ends; `?local=0` hides the form again. Hiding the form
  doesn't stop manual logins, so this gives no extra access. Combine it with:
  - `loginredirect=0` if an "Alternate login URL" is set, for example
    `login/index.php?loginredirect=0&local=1`.
  - `saml=off` (SAML2 plugin) or `noredirect=1` (OpenID Connect plugin) if
    that plugin sends visitors straight to its own login page.
- Moodle 5.3's sticky buttons at the bottom of long forms, such as "Update
  profile", stay visible when scrolling to the end of the page. Before, the
  GCWeb footer covered them. The page also leaves room at the bottom so the
  buttons don't hide the end of the footer.
- The section headings on user profile pages (such as "User details") are
  the same size as other level 3 headings. Before, they were the size of
  normal text.
- The sign-up page has a single heading and its fields line up under their
  labels. Form fields on other pages also line up correctly.
- Following GC Design System guidance, text fields in forms with labels above
  the fields (such as sign-up, multi-factor authentication, feedback and quiz
  password forms) are sized for the expected answer instead of stretching
  across the page. They never extend past the edge of the screen.
- Drop-down lists use the same text size and height as text fields.
- The account items in the application bar stay on one line. On medium
  screens (below 1200 pixels wide) the user menu shows only the user's picture,
  and the "Edit mode" switch and the "Account settings" and "Sign out" buttons
  show only their icons, to leave room for the site name. Screen readers still
  announce their names, and they show a tooltip on mouse hover.
- Application bar plugin icons are white and appear side by side.
- Application bar plugin icons (notifications, messages and others) now also
  appear on phones.
- Separators in the main menu are visible again.
- New setting: "Moodle main menu items" (Header tab) chooses which of the links
  Moodle adds to the main menu are shown: Home, Dashboard, My courses, Calendar
  (guests only) and Site administration. All are shown by default. Custom menu
  items are not affected.
- Main menu dropdowns now open right below their menu item.
- New setting: Main menu "More" (Header tab, on by default). When the main menu
  has more items than fit on one line, the extra items move into a "More" menu
  at the end, like in Moodle. Turn it off to keep the old behaviour.
- On course pages, the "Open course index" button is now an icon to the left of
  the page title, with a tooltip, instead of a full-width button.
- Tooltips are readable again: their text was too small.
- As in Moodle, a button at the right end of the page title hides and shows
  the blocks. Each user's choice is remembered. Unlike Moodle, the blocks are
  shown until the user hides them. On screens 992 pixels wide or more, the
  blocks stay in a column beside the content, and the content widens when they
  are hidden. On smaller screens, they open in a panel over the page.
- The buttons that open the course index and the blocks start beside the page
  title. On screens 768 pixels wide or more, they stay in view in the page
  margins while you scroll, so you can open the course index or the blocks
  from anywhere on a long page. When the page is 1200 pixels wide or more,
  they sit in the empty margins outside the content. On narrower pages, the
  content leaves room for them. Either way, they never cover it. On screens
  992 pixels wide or more, the blocks button also closes the blocks, so you
  can hide them without scrolling back to the top.
- Moodle's "Edit mode" switch is now in the application bar, to the left of
  the plugin icons. It replaces the "Turn editing on/off" button and the
  three-dots course menu on course pages, and the "Customise this page" button
  on the Dashboard. Course settings and other course links are in the course
  navigation and its "More" menu.
- New "Home page navigation" setting (Frontpage tab) decides who sees the site
  navigation (Home, Settings, Participants and so on) on the Home page: always
  (Moodle's default), only site admins and managers, only when Edit mode is on
  (the default, so visitors see the page content first), or never.
- The theme settings tabs were reorganised: General, Advanced, Frontpage,
  Course lists, Profile, Header, Alerts, Footer, Sign in, Style guide and
  About. The new Frontpage tab holds the Home page settings (title, heading,
  links to pages, hidden activities and Home page navigation). The new Sign in
  tab holds "Confirm sign out" and "Alternate sign-out URL".
  "Add site name to title" moved to the Header tab. Saved values are kept.
- New "Unneeded blocks" setting (General tab), like in Moodle's Boost theme.
  Blocks listed there can't be added to pages. Default: navigation, settings
  and course_list.
- The "Wrap recently accessed courses list" setting was removed. In Moodle 5
  the Recently accessed courses block pages through its courses with Next and
  Previous buttons, so the setting no longer did anything. Its saved value is
  deleted when the theme is upgraded.
- Removed the Nav Drawer tab settings that showed or hid Home, Dashboard,
  My courses, Calendar, Private files and Content bank inside a course. Moodle 5
  shows the same main menu on every page and puts Content bank in the course
  navigation. Course pages now show the same main menu items as other pages
  (use "Moodle main menu items" on the Header tab to hide them everywhere), and
  Content bank is always in the course navigation for users allowed to use it.
  The saved values are deleted when the theme is upgraded.
- The Nav Drawer tab was removed. "Show nav drawer to students" moved to the
  General tab and is now called "Show course index to students". When it's
  off, only users who can edit the course see the course index. The "Nav Drawer
  Default" setting was removed: like Moodle, the
  course index now starts open until each user closes it, and Moodle remembers
  that choice. Its saved value is deleted when the theme is upgraded.
- Page actions such as "Bulk actions" in an editing course now appear at the
  right end of the page title row. The bulk actions bar at the bottom of the
  window shows its actions in one row, like in the Boost theme.
- The Government of Canada signature in the header is now the same size as on
  Canada.ca application pages, and it shrinks on narrower screens the same way.
  On small screens, the language link shows the language code (for example
  "FR") beside the signature, as on Canada.ca.
- The header and main menu now display correctly at every window width when
  the browser is zoomed or the screen is scaled (for example 150%). Before, at
  a few widths, parts of the header or the main menu could disappear.
- Course cards on the Home page, course category pages, the Dashboard and My
  courses (Course overview, Card view) now keep a steady size of about 300 to
  390 pixels wide, whatever space the list has (for example with or without
  blocks). More space shows more cards per row instead of bigger cards. The
  "Columns" course list setting was removed, along with its one-card-per-row
  layout that showed the image beside the text. Its saved value is deleted when
  the theme is upgraded.
- Long course summaries in course lists (Home page and course category pages)
  are now shortened, followed by a "Show more" button that reveals the rest.
  The "Summary" setting on the Course lists tab replaces the old on/off
  checkbox and sets the length: None, Short (4 lines, the default), Medium
  (8 lines) or Full length. Sites that had summaries turned on get Short; sites
  that had them off still show none. The summary is shortened as soon as the
  page loads, so the page doesn't jump when JavaScript starts. The button works
  with a keyboard and tells screen readers which course it belongs to and
  whether the summary is expanded. Screen readers can always read the whole
  summary, and moving keyboard focus to a link in the hidden part expands it.
  Short summaries don't get a button.
- The unused "Scroll" course list option was removed. It never had a setting
  on the admin page.
- "Filter courses by language" (Course lists tab) works again on the Home
  page, All courses, course category pages and course search results. Before,
  those lists never checked the course language, so courses forced to the
  other language were still listed.
- Participants page: the role list that opens when you edit a user's roles is
  no longer cut off inside the table, even when the course has only one
  participant. The "Active" status is now dark green (#357A32) with white text
  and the "Suspended" status is amber (#F0AD4E) with dark text, both readable
  at WCAG AA contrast.
- Blue "info" badges (for example "Hidden from students" and "Info" in the
  security checks) and red "danger" badges (for example "Locked" in forums and
  "Error" in the security checks) now have solid colours, so their white text
  is readable at WCAG AA contrast.
- Moodle's own components (form controls, pagination, progress bars, nav pills,
  selected list items, validation messages, links and so on) now use the GCWeb
  colours instead of Boost's: GCWeb blue for primary, and the WET success,
  info, warning and danger colours. Administrators can still change them in
  "Raw initial SCSS", for example `$primary: #26374a;`.
- New "Colour scheme" setting on the General tab of the theme settings, with
  3 choices:
  - **GCWeb for Applications** (default): the colours of the Government of
    Canada Web template for applications. Sites that upgrade keep the same
    look.
  - **GC Design System colours**: a lighter look with the colours of the GC
    Design System: white site name and menu bands, a thick dark line above
    the menu with no lines between its items, drop-down menus shown as
    floating cards whose links are underlined only when you point to them,
    dark blue buttons and a white
    course index. Pages keep the GCWeb layout and WET features, so
    course content doesn't need to change.
  - **Custom colours**: choose 4 colours, for example for an intranet: the
    site name band, the menu band, the course index and an accent colour
    (links, primary buttons, the phone menu buttons and the line under an
    open menu). The theme picks white or dark text for each band and the
    shades for borders and hover effects, so text always has at least 4.5:1
    contrast. The accent must have at least 4.5:1 contrast with white; the
    setting won't save a lighter colour.

  Changing the scheme or the colours purges the theme caches. The WET menu
  panel on phones and the GCWeb search button follow the scheme too: the
  accent colour and darker shades of it with custom colours. A light course
  index gets a thin grey line along its edge so it stands apart from the page.
- If Moodle's experimental colour modes are turned on (Boost's "Enable colour
  modes" setting), pages that use GCWeb stay in light mode. GCWeb has no dark
  colours yet, and mixing Moodle's dark colours with GCWeb's light ones would
  make text hard to read.
- Main menu dropdowns with many items, such as Site administration, are no
  longer cut off. Scroll the page to reach the last items.
- Course summaries in course lists are now cleaned like the rest of Moodle's
  course lists: scripts and some unsafe markup that teachers enter are removed.
  If a summary relied on such markup, edit it with the editor's HTML view.
- The "Show profile section" settings for User picture, Additional names,
  Interests and Optional now hide those sections of the Edit profile page. They
  had no effect before. Sites that kept the defaults see no change.
- Resetting the theme settings no longer makes Moodle ask to install the theme
  again.
- Names that a user enters are now shown as plain text in page headings, and
  another user's name is only added to a page heading for someone who may see
  that user's profile.
- Links are now the WET and Canada.ca link blue (`#284162`) instead of the
  dark grey-green (`#284142`) the theme used before.
- Text and media areas (labels) no longer show their text in bold. WET's
  "label" badge style was being applied to them.
- "Expand all" and "Collapse all" on course pages work again. The course
  index was placed where Moodle looks for the course sections, so Moodle
  opened and closed the course index sections instead.
- The focus outline on light buttons uses the same blue as links (`#284162`).
- Participants and other pages with first name / last name letter filters: the
  rows of letters no longer have a large gap between them.
- Browsers now load the theme's latest styles after an upgrade or a cache purge,
  instead of keeping an old copy.
- The theme's styles are now SCSS files (in the `scss` folder) that Moodle
  compiles into its single theme stylesheet, like other Boost-based themes.
  The old `style/wet-boew-moodle.css` file was removed. The page looks the same.
  What this means for site administrators:
  - After changing the theme's SCSS files, purge Moodle's caches to see the
    change.
  - The GCWeb colours and sizes are SCSS variables named `$gcweb-...` (see
    `scss/gcweb/_variables.scss`). To change one, set it in the "Raw initial
    SCSS" setting on the Advanced tab. For example:
    `$gcweb-link-color: #1d4f7a;`
  - CSS in the "Raw SCSS" setting now comes after the theme's own styles, so
    it can override them without `!important`.
  - Moodle now flips the theme's styles for right-to-left languages, and the
    embedded and maintenance pages also get the GCWeb styles.
  - The colours are also available as CSS custom properties (`--gcweb-...`).
    This gets the theme ready for a dark mode once the GC Design System
    defines one. The theme has no dark mode yet.
- If the "Raw initial SCSS" or "Raw SCSS" setting no longer compiles with
  Moodle 5.3 (for example, old Bootstrap 4 code), the upgrade turns it off by
  commenting out every line, with a note at the top. Nothing is deleted:
  review and fix the code on the Advanced tab, then remove the `//` at the
  start of each line. SCSS saved after the upgrade isn't checked: if it
  doesn't compile, Moodle shows plain Boost styles instead of GCWeb, so test
  changes on a test site first.
- The "Course image aspect ratio" setting now applies to the course card images
  on all of those pages.
- My courses now uses the GCWeb page layout.
- The "You are here" breadcrumb trail shows the full path again, as in
  Moodle 3.x (for example Dashboard > Courses > Course > Section > Activity).
  Repeated items are removed, so the Home page shows "Home" instead of
  "Home > Home".
- Pages that had no breadcrumbs, or only part of the path, now have them:
  site administration pages (the path comes from the Site administration
  menu), Edit profile, Participants, Calendar and course pages that left out
  the course (for example Course administration). Repeated neighbours such
  as "Notes > Notes" are shown once.
- The "Pre-breadcrumbs" setting (Header tab) now works. Its links appear
  before "Home", for example a link to your department's website. It never
  worked in the Moodle 3.x versions of the theme.
- Breadcrumbs now follow Canada.ca by default: the first item is the site
  name and the current page is left out, because the page heading already
  shows it. Two new settings on the Header tab change this: "First
  breadcrumb" (site name, "Home" or nothing) and "Current page in
  breadcrumbs". To keep the Moodle 3.x look, choose "Home" and turn on
  "Current page in breadcrumbs".
- Breadcrumbs use the chevron separator and slightly smaller text of the GC
  Design System, and wrap onto more lines on small screens instead of being
  cut off. The chevron follows the text colour and stays visible in Windows
  high contrast mode.
- Page headings no longer end with " | " and the site name. Moodle adds the
  site name to every page title, and some pages use their title as the
  heading (for example Dashboard, My courses and Messages).
- The top of the course index shows the course name as a link to the course
  page, as in Boost.
- The mobile menu has a fixed width. It no longer grows when a submenu opens,
  long item names wrap onto a second line, and the Canada flag stays visible.
- Keyboard users now see a clear focus ring on dropdown menu links, such as
  the "⋮" edit menus. Mouse users see no change.
- Opening a tab, course section or activity from a link (for example the
  General tab in Site administration) no longer draws a focus ring around
  it. The focus still moves there for keyboard and screen reader users.
- The home page heading now uses the Home page title setting, as the page
  title already did. Page headings, the course list and the date modified line
  also read less from the database.
- Every page now has its own heading (H1). Site administration pages,
  course pages such as the grader report, completion and backup, and
  activities show the page or activity name instead of the site name, the
  course name or the section name. A heading just below it that repeated the
  same words is no longer shown, so screen reader users don't hear it twice.
- Section headings on Site administration settings pages (for example
  "Common settings") and the page titles in admin search results are larger
  again, as in Moodle's Boost theme. Before, they were no bigger than the
  text around them. Headings on the theme's Style guide and About tabs now look
  like headings on any other page.
- The icon on alerts shown inside a table (for example "No fields have been
  defined" on the User profile fields page) now sits inside the alert instead
  of on its border.
- The icon on alerts that can be dismissed (for example "Changes saved" after
  saving a settings page) now sits at the start of the message instead of on
  the close button.
- Content laid out in rows of columns now lines up as in Boost. For example,
  the category heading on the User profile fields page was pushed to the right.
- Headings of sections that can be collapsed (for example on the Edit profile
  page and the course page) now line up with their expand/collapse button.
- The "Experimental" site type indicator is now a yellow top border
  (#FFE601) instead of a black one.
- The login page no longer has a hidden "Skip to create new account" link.
  The "Register" button is a Tab press or two after "Sign in".
- Removed 134 old Moodle 3.x icon images that the theme carried but never
  showed: Moodle displays those icons with Font Awesome.
- The 51 icon images that Moodle can still show as images now use Moodle's
  own icons, which are cleaner and sharper. For 14 of them (gradebook
  aggregation, activity completion, locked setting, advanced setting and
  dropdown icons), the theme has copies with darker colours, so they reach
  4.5:1 contrast on white instead of about 3:1.
- The site favicon now shows on every page, including the maintenance page.
  Site administrators can replace it in Site administration > Appearance >
  Logos (Favicon). Without one, the theme uses the Canada.ca favicon.
- Fixed the hidden heading and a French typo on the CLI maintenance pages.
  To use one, copy `assets/climaintenance-en-fr.html` (English first) or
  `assets/climaintenance-fr-en.html` (French first) to `climaintenance.html` in
  the Moodle data folder. Delete the file to end maintenance.
- When maintenance mode is on (Site administration > Server > Maintenance
  mode), visitors see the GCWeb maintenance page with the message in both
  official languages side by side, like the CLI maintenance pages. The
  visitor's language, as chosen by Moodle, is on the left. The maintenance
  message entered by the administrator shows under it, as typed. Upgrade
  pages use the same simple layout in one column.
- The "Page not found" page now has the GCWeb look and shows its message in
  the user's language (English or French), with a link back to the site. It
  still returns a real 404 status and keeps Moodle's support contact and
  "Send a message" form. To use it, point the web server's 404 error at
  Moodle's error page. For Apache: `ErrorDocument 404 /error/index.php` (add
  the site's path if Moodle isn't at the root of the domain). The language
  link keeps the visitor on the address they asked for (Apache passes it to
  the error page). Sites that still point it at the old
  `/theme/gcweb/layout/404.php` get the same page.
- The fonts now come from the site instead of Google Fonts, so pages look the
  same offline and behind firewalls that block font services. Body text uses
  "Noto Sans", "Noto Sans Canadian Aboriginal", sans-serif and headings use
  Lato, "Noto Sans", "Noto Sans Canadian Aboriginal", sans-serif. Noto Sans
  Canadian Aboriginal shows Indigenous syllabics (for example Inuktitut and
  Cree). Lato and Noto Sans Canadian Aboriginal are in the theme's `fonts`
  folder; Noto Sans comes with the Boost theme. All are under the SIL Open
  Font License 1.1 (see `thirdpartylibs.xml`). To use different fonts, set
  `$gcweb-font-family-base` or `$gcweb-font-family-headings` in "Raw initial
  SCSS".
- The page footer now shows Moodle's "Services and support" (site
  administrators only), "Contact site support" (follows the "Support
  availability" setting) and "Powered by Moodle". It never shows the Moodle
  version; site administrators can find it in Site administration >
  Notifications. When they are turned on in Site
  administration > Development > Debugging, the performance info, page info
  and validator links show in a dark band at the bottom of the page.
- New Footer tab settings for these links:
  - "Services and support link": the address of the "Services and support"
    link. Leave it empty to remove the link. **On upgrade, it is set to the
    theme maintainer's contact page, <https://www.tngconsulting.ca/contact>.**
    Change it to your own support page if you have one. It replaces Moodle's
    own "Services and support link" setting.
  - "Contact site support link": turn it off to remove the link.
  - The "Moodle Logo" setting is now called "Moodle branding". It also shows
    or hides "Powered by Moodle" on every page, not just the Moodle logo on
    the site home page. The "Home link" setting no longer affects the site
    home page.
- The "Log out" link in "You are logged in as ... (Log out)" in the footer is
  underlined, so it stands out from the text around it.
- When the footer settings leave nothing to show, the dark blue band at the
  top of the footer is left out.
- New settings: "Alternate logo (English)" and "Alternate logo (French)"
  (Header tab) replace the Government of Canada signature at the top left of
  the page. English pages use the English logo. French pages use the French
  logo, or the English one if there is no French logo. Without a logo, the
  page shows the Government of Canada signature. The logo is shown up to 40
  pixels high, and the header makes room for its width (the size is read from
  the file when it is saved). SVG is recommended. Screen readers read the
  organization name set under each logo ("Name in the alternate logo"), in the
  page language first, then in the other official language, or the site name if
  none is set. Under the Federal Identity Program, sites open to the public must
  show the Government of Canada signature; only internal sites (such as an
  intranet) may use a departmental signature instead. The signature must be
  bilingual, with the page language first.
- We have completed initial development and specification design.
- The theme is now compatible with Moodle LMS 3.9, 3.10 and 3.11.
- The theme now supports H5P activity content types and the H5P Content Bank.
- Corrected some display issues on the Dashboard, Feedback activity, page footer and in the menu in mobile view.
- Addressed several reported accessibility issues.
- Dropped support for Internet Explorer (IE) 11. Added alert message for these users.

TODO list:

- Ongoing quality assurance and WCAG 2.2 level AA testing (and fixing).
- Code cleanup.
- Update documentation.
- Develop the next version compatible with Moodle LMS 6.3 LTS.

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

The button appears when **Show Report a problem on this page button** is on (**Site administration > Appearance > GCWeb**, Footer tab). Signed-in people get a short form. Each report goes to one group only:

| Problem | Goes to |
|---|---|
| "Something is broken" | Site support. |
| A content problem on a page that isn't in a course (home page, dashboard, profile and so on) | Site support. |
| A content problem on a course or activity page | The first group found, in this order: the course teachers, the category teachers, the course managers, the category managers, the site managers. If there is no one, site support. |

- **Site support** is the **Support email** address (**Site administration > Server > Support contact**), or the support user if `$CFG->supportuserid` is set in Moodle's `config.php` file. If neither is set, all site administrators get the report.
- **Category** means the course's own category first, then each category above it.
- **Teachers and managers** are people whose role is based on the Teacher or Manager role and has the **Receive "Report a problem on this page" reports for the course** capability (`theme/gcweb:receiveproblemreports`). Non-editing teachers don't receive reports. To stop a role from receiving them, remove the capability in **Site administration > Users > Permissions > Define roles**. People with suspended accounts or suspended enrolments don't receive reports.
- Teachers, managers, site administrators and the support user get a Moodle notification and, depending on their notification preferences, an email. The support email address gets an email.
- If someone can't access the course they report on, the report goes to site support.
- People who are **not signed in** are sent to Moodle's own **Contact site support** page, which sends to the support email address (or the main site administrator if there isn't one). The button is hidden from them if **Support availability** doesn't allow it.
- Each person can send up to 10 reports an hour.
- If the **Report a problem URL** setting has an address, the button opens that page instead, for everyone.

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
