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

/**
 * Stops a JavaScript error from the GCWeb v5 menu script when the screen size changes.
 *
 * GCWeb's theme.js includes the script for the GCWeb v5 menu (.gcweb-menu), which this theme
 * doesn't use. Each time WET changes view (small, medium, large and so on), that script looks for
 * submenu items anywhere on the page, not only in its own menu. It finds the items that WET's
 * mobile menu panel (#mb-pnl) builds for menus with a third level, sets aria-expanded on the first
 * one, then fails because that markup isn't what it expects.
 *
 * When the page has no GCWeb v5 menu, this module removes that one view handler. The vendored WET
 * files stay unchanged. If a future WET version changes the handler, nothing is removed and the
 * page works as before.
 *
 * @module     theme_gcweb/wet_menu_fix
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

/** @var {string[]} The view events that WET triggers on the document, in the "wb" namespace. */
const VIEWEVENTS = ['xxsmallview', 'xsmallview', 'smallview', 'mediumview', 'largeview', 'xlargeview'];

/**
 * Whether a jQuery handler is the GCWeb v5 menu's view handler.
 *
 * It is the only WET view handler that switches on the view names.
 *
 * @param {object} handleObj A jQuery handler record.
 * @returns {boolean}
 */
const isGCWebMenuViewHandler = (handleObj) => handleObj.namespace === 'wb'
    && String(handleObj.handler).includes('"xxsmallview"');

/**
 * Remove the GCWeb v5 menu's view handler when the page has no GCWeb v5 menu.
 */
export const init = () => {
    // The document, wrapped by the copy of jQuery that WET loaded. It isn't the same copy as Moodle's jquery module.
    const wetdoc = window.wb?.doc;
    if (!wetdoc?.constructor?._data || document.querySelector('.gcweb-menu')) {
        return;
    }
    // WET keeps no reference to this handler, so find it in jQuery's list of handlers for the document.
    const events = wetdoc.constructor._data(document, 'events') || {};
    VIEWEVENTS.forEach((type) => {
        (events[type] || []).filter(isGCWebMenuViewHandler).forEach((handleObj) => {
            wetdoc.off(type + '.wb', handleObj.handler);
        });
    });
};
