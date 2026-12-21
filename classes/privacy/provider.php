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

/**
 * Privacy Subsystem implementation for theme_gcweb.
 *
 * @package   theme_gcweb
 * @copyright 2016-2026 TNG Consulting Inc. <www.tngconsulting.ca>
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace theme_gcweb\privacy;

use core_privacy\local\metadata\collection;

/**
 * Privacy information for the GCWeb theme.
 *
 * The theme stores no personal data itself. The "Report a problem on this page" form sends the
 * report through Moodle's messaging system, or by email to the support email address.
 *
 * @package   theme_gcweb
 * @copyright 2026 His Majesty the King in Right of Canada
 * @license   https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class provider implements \core_privacy\local\metadata\provider {
    #[\Override]
    public static function get_metadata(collection $collection): collection {
        $collection->add_subsystem_link('core_message', [], 'privacy:metadata:core_message');
        $collection->add_external_location_link('supportemail', [
            'fullname' => 'privacy:metadata:supportemail:fullname',
            'pageurl' => 'privacy:metadata:supportemail:pageurl',
            'details' => 'privacy:metadata:supportemail:details',
        ], 'privacy:metadata:supportemail');
        return $collection;
    }
}
