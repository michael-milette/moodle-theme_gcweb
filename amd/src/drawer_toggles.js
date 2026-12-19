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
 * Keeps the page where it is when the course index or the block drawer is closed with the mouse.
 *
 * When a drawer closes, theme_boost moves the focus to the button that opens it. In Boost, that button
 * is fixed to the window, so the page doesn't move. In GCWeb, the open buttons stay in view while the page
 * scrolls only from 768px wide. On narrower screens they stay beside the page title, so the browser scrolls
 * back to the top of the page to show the button.
 *
 * After a mouse click or a tap, this module stops that scroll. The focus still moves to the open button,
 * as in Boost. After the keyboard (Enter or Space), the page still scrolls, so that keyboard users can
 * see where the focus is.
 *
 * From 992px wide, the block drawer button also closes the drawer. Its hidden label changes with CSS, and
 * this module changes its tooltip to match.
 *
 * @module     theme_gcweb/drawer_toggles
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Drawers from 'theme_boost/drawers';
import {Tooltip} from 'bootstrap';

const BLOCKDRAWERID = 'theme_boost-drawers-blocks';

const SELECTORS = {
    BLOCKSBUTTON: '.gcweb-blocks-toggle',
    CLOSEBUTTON: '[data-toggler="drawers"][data-action="closedrawer"]',
    OPENBUTTON: '.gcweb-courseindex-toggle, .gcweb-blocks-toggle',
};

/** @var {number} How long after a close button click to keep the page still, in milliseconds. */
const KEEPSTILL = 1000;

/** @var {number} When a drawer close button was last pressed with the mouse or by touch, from performance.now(). */
let closedwithpointerat = -KEEPSTILL;

/**
 * Make the block drawer button's tooltip say what the button will do now.
 *
 * @param {boolean} open Whether the block drawer is open.
 */
const updateBlocksTooltip = (open) => {
    const button = document.querySelector(SELECTORS.BLOCKSBUTTON);
    if (!button) {
        return;
    }
    const text = button.querySelector(open ? '.gcweb-toggle-close' : '.gcweb-toggle-open').textContent;
    // Bootstrap moves the title to data-bs-original-title once the tooltip is set up.
    button.setAttribute(button.hasAttribute('data-bs-original-title') ? 'data-bs-original-title' : 'title', text);
    Tooltip.getInstance(button)?.setContent({'.tooltip-inner': text});
};

/**
 * Set up the drawer open buttons.
 */
export const init = () => {
    document.addEventListener(Drawers.eventTypes.drawerShown, (e) => {
        if (e.target.id === BLOCKDRAWERID) {
            updateBlocksTooltip(true);
        }
    });
    document.addEventListener(Drawers.eventTypes.drawerHidden, (e) => {
        if (e.target.id === BLOCKDRAWERID) {
            updateBlocksTooltip(false);
        }
    });
    // The block drawer may already have opened before this module loaded.
    if (document.getElementById(BLOCKDRAWERID)?.classList.contains('show')) {
        updateBlocksTooltip(true);
    }

    // A click from the keyboard has a detail (click count) of 0.
    document.addEventListener('click', (e) => {
        if (e.target.closest(SELECTORS.CLOSEBUTTON)) {
            closedwithpointerat = e.detail > 0 ? performance.now() : -KEEPSTILL;
        }
    }, true);

    // theme_boost calls focus() on the open button twice: when the close button is clicked, and again 300ms later.
    document.querySelectorAll(SELECTORS.OPENBUTTON).forEach((button) => {
        button.focus = (options = {}) => {
            const preventScroll = options.preventScroll || performance.now() - closedwithpointerat < KEEPSTILL;
            HTMLElement.prototype.focus.call(button, {...options, preventScroll});
        };
    });
};
