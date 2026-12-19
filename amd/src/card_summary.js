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
 * Shortens long course summaries in course lists, with a "Show more" button.
 *
 * The summary is only shortened on screen: screen readers still read all of it. The theme CSS
 * shortens it as soon as the page loads (body.jsenabled), so the page doesn't jump; this script
 * adds the button. The button appears only when the summary is cut off, and says whether it is
 * expanded. Moving keyboard focus into the cut-off part (for example to a link) expands the
 * summary, so focus is never hidden. Without JavaScript, the whole summary shows.
 *
 * @module     theme_gcweb/card_summary
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getStrings} from 'core/str';

const SELECTORS = {
    summary: '[data-region="gcweb-cardsummary"]:not([data-gcweb-cardsummary-ready])',
};

const CLASSES = {
    expanded: 'gcweb-cardsummary-expanded',
    toggle: 'btn btn-link gcweb-cardsummary-toggle',
    hidden: 'visually-hidden',
};

let idcount = 0;

/**
 * Give an element a unique id, if it has none.
 *
 * @param {HTMLElement} element
 * @returns {string} The element's id.
 */
const ensureId = (element) => {
    while (!element.id) {
        const id = `gcweb-cardsummary-${++idcount}`;
        if (!document.getElementById(id)) {
            element.id = id;
        }
    }
    return element.id;
};

/**
 * Set up one summary.
 *
 * @param {HTMLElement} summary The course summary.
 * @param {string} showmore Text of the button when the summary is shortened.
 * @param {string} showless Text of the button when the summary is expanded.
 */
const setup = (summary, showmore, showless) => {
    summary.dataset.gcwebCardsummaryReady = '1';

    const button = document.createElement('button');
    button.type = 'button';
    button.className = CLASSES.toggle;
    button.hidden = true;
    button.setAttribute('aria-controls', ensureId(summary));
    const label = document.createElement('span');
    button.append(label);
    // The course name tells screen reader users which card the button belongs to.
    if (summary.dataset.coursename) {
        const name = document.createElement('span');
        name.className = CLASSES.hidden;
        name.textContent = `: ${summary.dataset.coursename.trim()}`;
        button.append(name);
    }
    summary.after(button);

    let expanded = false;
    // Move the cut-off up to the end of the last whole line, so no line is cut in half.
    const snapToLine = () => {
        const box = summary.getBoundingClientRect();
        const limit = box.top + summary.clientHeight + 0.5;
        const range = document.createRange();
        range.selectNodeContents(summary);
        let bottom = 0;
        for (const rect of range.getClientRects()) {
            if (rect.height && rect.bottom <= limit && rect.bottom > bottom) {
                bottom = rect.bottom;
            }
        }
        if (bottom > box.top) {
            summary.style.maxHeight = `${Math.ceil(bottom - box.top)}px`;
        }
    };
    const update = () => {
        summary.style.maxHeight = '';
        const cutoff = !expanded && summary.scrollHeight > summary.clientHeight + 1;
        if (cutoff) {
            snapToLine();
        }
        // Expanded summaries keep their button so they can be shortened again.
        button.hidden = !expanded && !cutoff;
    };
    const setExpanded = (state) => {
        expanded = state;
        summary.classList.toggle(CLASSES.expanded, expanded);
        button.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        label.textContent = expanded ? showless : showmore;
        update();
    };

    button.addEventListener('click', () => setExpanded(!expanded));
    summary.addEventListener('focusin', () => {
        if (!expanded && !button.hidden) {
            setExpanded(true);
        }
    });
    // Recheck when the card width changes, or when an image in the summary loads.
    new ResizeObserver(update).observe(summary);
    summary.addEventListener('load', update, true);

    setExpanded(false);
};

/**
 * Set up every course card summary on the page.
 */
export const init = async() => {
    const summaries = document.querySelectorAll(SELECTORS.summary);
    if (!summaries.length) {
        return;
    }
    const [showmore, showless] = await getStrings([
        {key: 'showmore', component: 'core'},
        {key: 'showless', component: 'core'},
    ]);
    summaries.forEach((summary) => setup(summary, showmore, showless));
};
