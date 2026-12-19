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
 * Lets the block drawer and the course index stay open together from 992px wide.
 *
 * On screens from 992px to 1399px wide, theme_boost closes every other drawer when one opens, and
 * saves that as the user's preference, because its drawers float over the page there. From 992px
 * wide, the GCWeb block drawer is a column in the page instead, so it doesn't need to close when the
 * course index opens, or close the course index when it opens. On smaller screens, both drawers
 * cover the page, so Boost's behaviour is kept.
 *
 * @module     theme_gcweb/block_drawer
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Drawers from 'theme_boost/drawers';
import {isSmall} from 'core/pagehelpers';

const BLOCKDRAWERID = 'theme_boost-drawers-blocks';

/** @var {HTMLElement|null} The drawer that is opening, while theme_boost closes the others. */
let opening = null;

/**
 * Set up the listeners, then open the block drawer if it should be open.
 *
 * The drawer is rendered closed, so that theme_boost doesn't open it on page load, before these
 * listeners exist, and close the course index.
 *
 * @param {boolean} open Whether the drawer should be open.
 */
export const init = (open) => {
    // Boost closes the other drawers while the show event bubbles through the document.
    // Note the opening drawer before that (capture phase), and forget it after (window, bubble phase).
    document.addEventListener(Drawers.eventTypes.drawerShow, e => {
        opening = e.target;
    }, true);
    window.addEventListener(Drawers.eventTypes.drawerShow, () => {
        opening = null;
    });

    document.addEventListener(Drawers.eventTypes.drawerHide, e => {
        if (!opening || opening === e.target || isSmall()) {
            return;
        }
        if (opening.id === BLOCKDRAWERID || e.target.id === BLOCKDRAWERID) {
            e.preventDefault();
        }
    }, true);

    const drawerNode = document.getElementById(BLOCKDRAWERID);
    if (open && drawerNode && !isSmall()) {
        Drawers.getDrawerInstanceForNode(drawerNode).openDrawer({focusOnCloseButton: false, setUserPref: false});
    }
};
