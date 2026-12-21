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
 * Sends the "Report a problem on this page" form without leaving the page.
 *
 * Without JavaScript, the form posts normally and the person comes back to the page with a
 * notification. With it, the form is sent in the background, then replaced by the thank-you
 * message, which gets keyboard focus. If sending fails, the error shows above the Submit button.
 *
 * @module     theme_gcweb/problem_report
 * @copyright  2026 His Majesty the King in Right of Canada
 * @author     Michael Milette
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {getString} from 'core/str';

const SELECTORS = {
    form: '[data-region="problemreport-form"]',
    error: '[data-region="problemreport-error"]',
    thanks: '[data-region="problemreport-thanks"]',
    submit: '[type="submit"]',
};

/**
 * Show an error message above the Submit button. The alert role makes screen readers announce it.
 *
 * @param {HTMLElement} error The error container.
 * @param {string} message
 */
const showError = (error, message) => {
    error.hidden = false;
    error.textContent = message;
};

/**
 * Send the form in the background.
 *
 * @param {Event} event The submit event.
 */
const send = async(event) => {
    const form = event.target.closest(SELECTORS.form);
    if (!form) {
        return;
    }
    event.preventDefault();

    const container = form.parentElement;
    const error = container.querySelector(SELECTORS.error);
    const thanks = container.querySelector(SELECTORS.thanks);
    const submit = form.querySelector(SELECTORS.submit);
    error.hidden = true;
    error.textContent = '';
    submit.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {Accept: 'application/json'},
            credentials: 'same-origin',
        });
        // If the session has ended, the server answers with the login page instead of JSON.
        const result = await response.json();
        if (result.success) {
            form.hidden = true;
            thanks.hidden = false;
            thanks.focus();
            return;
        }
        showError(error, result.message);
    } catch (e) {
        showError(error, await getString('problemreport_failed', 'theme_gcweb'));
    } finally {
        submit.disabled = false;
    }
};

/**
 * Start sending the form in the background.
 */
export const init = () => {
    document.addEventListener('submit', send);
};
