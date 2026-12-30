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

use core_availability\info;
use local_icpro\local\config;
use local_icpro\local\milestones;
use local_icpro\local\remediation;

/**
 * Access after a result in an H5P or after watching enough of its video.
 *
 * @package    availability_icpro
 * @copyright  2026 Fliega {@link https://github.com/Fliega}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class condition extends \core_availability\condition {
    /** @var string[] What can count. */
    private const KINDS = ['score', 'watched'];

    /** @var int Course module of the H5P, 0 when it is gone. */
    private int $cmid;

    /** @var string Id of the part, empty for the whole H5P. */
    private string $part;

    /** @var string Result or watched share. */
    private string $kind;

    /** @var int Smallest percentage. */
    private int $min;

    /** @var \WeakMap|null Milestones of a course by person, as long as its course data live. */
    private static ?\WeakMap $loaded = null;

    /**
     * Constructor.
     *
     * @param \stdClass $structure Data of the condition from JSON.
     */
    public function __construct($structure) {
        if (!isset($structure->cm) || !is_number($structure->cm)) {
            throw new \coding_exception('Missing or wrong ->cm for the H5P milestone');
        }
        $min = (int) ($structure->min ?? 0);
        if ($min < 1 || $min > 100) {
            throw new \coding_exception('Missing or wrong ->min for the H5P milestone');
        }
        if (!in_array($structure->kind ?? '', self::KINDS, true)) {
            throw new \coding_exception('Missing or wrong ->kind for the H5P milestone');
        }
        $this->cmid = (int) $structure->cm;
        $this->min = $min;
        $this->kind = $structure->kind;
        $this->part = clean_param((string) ($structure->part ?? ''), PARAM_ALPHANUMEXT);
    }

    #[\Override]
    public function save() {
        return (object) ['type' => 'icpro', 'cm' => $this->cmid, 'part' => $this->part, 'kind' => $this->kind,
            'min' => $this->min];
    }

    #[\Override]
    public function is_available($not, info $info, $grabthelot, $userid) {
        $modinfo = $info->get_modinfo();
        if (!array_key_exists($this->cmid, $modinfo->get_cms())) {
            // Without the H5P nobody can reach the milestone, so the activity stays closed for everybody.
            return false;
        }
        $needed = $this->min / 100;
        $score = $this->kind === 'score' ? $needed : 0;
        $watched = $this->kind === 'watched' ? $needed : 0;
        if ($grabthelot) {
            self::$loaded ??= new \WeakMap();
            $people = self::$loaded[$modinfo] ?? [];
            $people[$userid] ??= milestones::of_course((int) $modinfo->get_course_id(), (int) $userid);
            self::$loaded[$modinfo] = $people;
            $reached = milestones::suffices($people[$userid][$this->cmid][$this->part] ?? null, $score, $watched);
        } else {
            $reached = milestones::has_reached($this->cmid, (int) $userid, $this->part, $score, $watched);
        }
        return $not ? !$reached : $reached;
    }

    #[\Override]
    public function get_description($full, $not, info $info) {
        // Names are looked up later, because the course data are not complete at this moment.
        return $this->description_callback([$this->cmid, $this->part, $this->kind, $this->min, $not ? 1 : 0]);
    }

    /**
     * The description, once the course data are complete.
     *
     * @param \course_modinfo $modinfo
     * @param \context $context
     * @param string[] $params
     * @return string HTML.
     */
    public static function get_description_callback_value(
        \course_modinfo $modinfo,
        \context $context,
        array $params
    ): string {
        [$cmid, $part, $kind, $min, $not] = $params;
        $cm = $modinfo->get_cms()[$cmid] ?? null;
        $a = (object) ['min' => (int) $min, 'part' => '',
            'name' => $cm ? $cm->get_formatted_name() : get_string('missing', 'availability_icpro')];
        $key = $kind === 'watched' ? 'desc_watched' : 'desc_score';
        if ($cm && $kind === 'score' && $part !== '') {
            $key .= '_part';
            $a->part = s(self::part_name($cm, $part));
        }
        return get_string($key . ($not ? '_not' : ''), 'availability_icpro', $a);
    }

    /**
     * Name of a part. Questions of an exam stay secret before the exam.
     *
     * @param \cm_info $cm
     * @param string $part
     * @return string
     */
    private static function part_name(\cm_info $cm, string $part): string {
        $secret = config::single_submission(config::get((int) $cm->id)) || !$cm->uservisible;
        if ($secret && !has_capability('local/icpro:configure', $cm->context)) {
            return get_string('somepart', 'availability_icpro');
        }
        return remediation::parts((int) $cm->id, false)[$part] ?? get_string('somepart', 'availability_icpro');
    }

    #[\Override]
    protected function get_debug_string() {
        return $this->kind . ' ' . $this->cmid . ($this->part === '' ? '' : '/' . $this->part) . ' >= ' . $this->min . '%';
    }

    #[\Override]
    public function update_after_restore($restoreid, $courseid, \base_logger $logger, $name) {
        global $DB;
        $row = \restore_dbops::get_backup_ids_record($restoreid, 'course_module', $this->cmid);
        if ($row && $row->newitemid) {
            $this->cmid = (int) $row->newitemid;
            return true;
        }
        if ($DB->record_exists('course_modules', ['id' => $this->cmid, 'course' => $courseid])) {
            // Duplicated inside of the course.
            return false;
        }
        $this->cmid = 0;
        $logger->process(
            'Restored item (' . $name . ') needs a milestone of an H5P that was not restored',
            \backup::LOG_WARNING
        );
        return true;
    }

    #[\Override]
    public function update_dependency_id($table, $oldid, $newid) {
        if ($table !== 'course_modules' || $this->cmid !== (int) $oldid) {
            return false;
        }
        $this->cmid = (int) $newid;
        return true;
    }
}
