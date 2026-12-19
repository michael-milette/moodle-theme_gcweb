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
 * Moves main menu items that do not fit on one line into a "More" menu, like core/moremenu.
 *
 * Core's module needs Bootstrap navigation markup, so it can't run on the WET menu (#wb-sm).
 * This module waits until WET has built the menu, then moves whole items between the menu bar
 * and the More menu. WET binds its mouse and keyboard handlers to the document, so moved items
 * keep working. Items with a submenu become collapsible sections (details and summary) inside
 * More, which the WET menu supports for both mouse and keyboard.
 *
 * @module     theme_gcweb/main_menu_more
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

const SELECTORS = {
    nav: '#wb-sm',
    menubar: '.menu[role="menubar"]',
    template: 'template[data-region="gcweb-moremenu"]',
    link: ':scope > a',
    submenu: ':scope > ul',
    menuitem: ':scope > a, :scope > details > summary',
    current: '.wb-navcurr, [aria-current="page"]',
};

const CLASSES = {
    enabled: 'gcweb-moremenu-enabled',
    current: 'wb-navcurr',
    item: 'item',
    expandicon: 'expicon',
    // WET adds this to the menu in the same step that it reports the menu ready (wb-ready.wb-menu).
    menubuilt: 'wb-navcurr-inited',
};

/**
 * Build the version of a menu bar item that is shown inside the More menu.
 *
 * @param {HTMLElement} item A top-level list item of the menu bar.
 * @returns {HTMLElement} A list item for the More menu.
 */
const createMoreItem = (item) => {
    const link = item.querySelector(SELECTORS.link);
    const submenu = item.querySelector(SELECTORS.submenu);
    const moreItem = document.createElement('li');
    moreItem.setAttribute('role', 'presentation');

    if (!submenu) {
        const copy = link.cloneNode(true);
        copy.classList.remove(CLASSES.item);
        copy.setAttribute('tabindex', '-1');
        moreItem.append(copy);
        return moreItem;
    }

    const summary = document.createElement('summary');
    summary.setAttribute('role', 'menuitem');
    summary.setAttribute('aria-haspopup', 'true');
    summary.setAttribute('tabindex', '-1');
    if (link.classList.contains(CLASSES.current)) {
        summary.classList.add(CLASSES.current);
    }
    link.childNodes.forEach((node) => {
        if (!node.classList?.contains(CLASSES.expandicon)) {
            summary.append(node.cloneNode(true));
        }
    });

    const list = submenu.cloneNode(true);
    list.className = 'list-unstyled';
    list.setAttribute('aria-expanded', 'false');
    list.setAttribute('aria-hidden', 'true');

    const details = document.createElement('details');
    details.append(summary, list);
    moreItem.append(details);
    return moreItem;
};

/**
 * Number the menu items of a list for assistive technologies, as WET does when it builds the menu.
 *
 * @param {HTMLElement} list A menu bar or menu.
 */
const setPositions = (list) => {
    const menuitems = Array.from(list.children)
        .map((child) => child.querySelector(SELECTORS.menuitem))
        .filter(Boolean);
    menuitems.forEach((menuitem, index) => {
        menuitem.setAttribute('aria-posinset', index + 1);
        menuitem.setAttribute('aria-setsize', menuitems.length);
    });
};

/**
 * Set up the More menu on the WET main menu.
 *
 * @param {HTMLElement} nav The WET main menu (#wb-sm).
 */
const setup = (nav) => {
    const menubar = nav.querySelector(SELECTORS.menubar);
    const template = nav.querySelector(SELECTORS.template);
    if (!menubar || !template || nav.classList.contains(CLASSES.enabled)) {
        return;
    }

    // The first item always stays in the menu bar, so there is nothing to move with fewer than two.
    const items = Array.from(menubar.children).map((item) => ({item, moreItem: createMoreItem(item)}));
    if (items.length < 2) {
        return;
    }
    nav.classList.add(CLASSES.enabled);

    const more = template.content.firstElementChild.cloneNode(true);
    const moreLink = more.querySelector(SELECTORS.link);
    const moreList = more.querySelector(SELECTORS.submenu);
    const overflows = () => menubar.scrollWidth > menubar.clientWidth;

    const layout = () => {
        // Start with every item in the menu bar, then move items from the end until the rest fit.
        more.remove();
        items.forEach(({item, moreItem}) => {
            moreItem.remove();
            menubar.append(item);
        });
        if (overflows()) {
            menubar.append(more);
            for (let index = items.length - 1; index > 0 && overflows(); index--) {
                items[index].item.remove();
                moreList.prepend(items[index].moreItem);
            }
        }
        moreLink.classList.toggle(CLASSES.current, moreList.querySelector(SELECTORS.current) !== null);
        setPositions(menubar);
        setPositions(moreList);
    };

    // The menu bar is only as wide as its items, so watch the row that holds it: that width is the space available.
    // Only lay out again when that width changes, so keyboard focus is not lost for nothing.
    const container = menubar.parentElement;
    let frame = null;
    let width = null;
    let forced = false;
    const schedule = (force = false) => {
        forced = forced || force;
        if (frame !== null) {
            return;
        }
        frame = window.requestAnimationFrame(() => {
            frame = null;
            if (forced || container.clientWidth !== width) {
                forced = false;
                width = container.clientWidth;
                layout();
            }
        });
    };

    new ResizeObserver(() => schedule()).observe(container);
    // Item widths change when web fonts load or when WET detects a text size change.
    // WET has its own copy of jQuery, so its events can only be heard through WET's jQuery (wb.doc).
    document.fonts?.ready.then(() => schedule(true));
    window.wb?.doc?.on('txt-rsz.wb', () => schedule(true));
    schedule(true);
};

/**
 * Start once WET has built the main menu. WET replaces the menu HTML while it builds it.
 *
 * WET has its own copy of jQuery, so its "ready" events don't reach Moodle's jQuery. Watch for the
 * class that WET adds to the menu instead. The menu may already be built when this module loads.
 */
export const init = () => {
    const nav = document.querySelector(SELECTORS.nav);
    if (!nav) {
        return;
    }
    const built = () => nav.classList.contains(CLASSES.menubuilt);
    if (built()) {
        setup(nav);
        return;
    }
    const observer = new MutationObserver(() => {
        if (built()) {
            observer.disconnect();
            setup(nav);
        }
    });
    observer.observe(nav, {attributes: true, attributeFilter: ['class']});
};
