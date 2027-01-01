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

namespace availability_icpro;

use local_icpro\local\remediation;

/**
 * Form of the condition.
 *
 * @package    availability_icpro
 * @copyright  2026 Fliega {@link https://github.com/Fliega}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class frontend extends \core_availability\frontend {
    /** @var array Activities by course and edited activity: the form asks twice. */
    private array $activities = [];

    #[\Override]
    protected function get_javascript_strings() {
        return ['error_activity', 'error_percent', 'kind', 'kind_score', 'kind_watched', 'label_min', 'part', 'somepart',
            'title'];
    }

    #[\Override]
    protected function get_javascript_init_params($course, ?\cm_info $cm = null, ?\section_info $section = null) {
        return [$this->activities($course, $cm)];
    }

    #[\Override]
    protected function allow_add($course, ?\cm_info $cm = null, ?\section_info $section = null) {
        return (bool) $this->activities($course, $cm);
    }

    /**
     * H5P activities of the course with their parts.
     *
     * @param \stdClass $course
     * @param \cm_info|null $edited Activity that is being edited.
     * @return array[]
     */
    private function activities(\stdClass $course, ?\cm_info $edited): array {
        $key = $course->id . '-' . ($edited->id ?? 0);
        if (!isset($this->activities[$key])) {
            $this->activities[$key] = [];
            foreach (get_fast_modinfo($course)->get_instances_of('h5pactivity') as $cm) {
                if (!$cm->uservisible || $cm->deletioninprogress || ($edited && (int) $edited->id === (int) $cm->id)) {
                    continue;
                }
                $parts = [];
                foreach (remediation::parts((int) $cm->id) as $id => $name) {
                    $parts[] = ['id' => (string) $id, 'name' => $name];
                }
                $this->activities[$key][] = ['id' => (int) $cm->id, 'name' => $cm->get_formatted_name(), 'parts' => $parts];
            }
        }
        return $this->activities[$key];
    }
}
