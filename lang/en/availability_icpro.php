<?php
// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <https://www.gnu.org/licenses/>.

/**
 * Texts of the condition "H5P milestone".
 *
 * @package    availability_icpro
 * @copyright  2026 Fliega {@link https://github.com/Fliega}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['desc_score'] = 'You reach at least {$a->min} % in {$a->name}';
$string['desc_score_not'] = 'You reach less than {$a->min} % in {$a->name}';
$string['desc_score_part'] = 'You reach at least {$a->min} % in "{$a->part}" of {$a->name}';
$string['desc_score_part_not'] = 'You reach less than {$a->min} % in "{$a->part}" of {$a->name}';
$string['desc_watched'] = 'You watch at least {$a->min} % of the video in {$a->name}';
$string['desc_watched_not'] = 'You watch less than {$a->min} % of the video in {$a->name}';
$string['description'] = 'Open an activity when the learner has reached a result in an H5P or watched enough of its video.';
$string['error_activity'] = 'Choose an H5P activity for the milestone.';
$string['error_percent'] = 'The percentage of the milestone must be a whole number from 1 to 100.';
$string['kind'] = 'What counts';
$string['kind_score'] = 'Result';
$string['kind_watched'] = 'Watched video';
$string['label_min'] = 'Smallest percentage';
$string['missing'] = 'an activity that no longer exists';
$string['part'] = 'Part of the H5P';
$string['pluginname'] = 'Restriction by H5P milestone';
$string['privacy:metadata'] = 'The condition stores no personal data. Results and watched shares belong to the plugin Interactive Content Pro.';
$string['somepart'] = 'one question';
$string['title'] = 'H5P milestone';
