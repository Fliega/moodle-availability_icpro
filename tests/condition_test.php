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

use core_availability\info_module;
use core_availability\tree;
use local_icpro\local\config;
use local_icpro\local\milestones;

/**
 * Tests of the condition "H5P milestone".
 *
 * @package    availability_icpro
 * @category   test
 * @copyright  2026 Fliega {@link https://github.com/Fliega}
 * @author     Fliega
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers \availability_icpro\condition
 * @covers \availability_icpro\frontend
 */
final class condition_test extends \advanced_testcase {
    /** @var \stdClass Course. */
    private \stdClass $course;

    /** @var \stdClass Learner. */
    private \stdClass $student;

    /** @var \cm_info H5P with one question of the id "q". */
    private \cm_info $h5p;

    #[\Override]
    protected function setUp(): void {
        parent::setUp();
        $this->resetAfterTest();
        $this->setAdminUser();
        $this->course = $this->getDataGenerator()->create_course();
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $generator = $this->getDataGenerator()->get_plugin_generator('local_icpro');
        $question = $generator->truefalse('q');
        $question['params']['question'] = '<p>Is water & ice the same?</p>';
        $this->h5p = $generator->activity($this->course, $generator->question_set([$question]), [], ['name' => 'Film A & B']);
    }

    /**
     * Data of a condition.
     *
     * @param string $part
     * @param string $kind
     * @param int $min
     * @return \stdClass
     */
    private function data(string $part = '', string $kind = 'score', int $min = 85): \stdClass {
        return (object) ['type' => 'icpro', 'cm' => (int) $this->h5p->id, 'part' => $part, 'kind' => $kind, 'min' => $min];
    }

    /**
     * Page that is closed by conditions.
     *
     * @param \stdClass[] $conditions
     * @param string $operator
     * @return \stdClass
     */
    private function page(array $conditions, string $operator = tree::OP_AND): \stdClass {
        return $this->getDataGenerator()->create_module('page', ['course' => $this->course->id,
            'availability' => json_encode(tree::get_root_json($conditions, $operator))]);
    }

    /**
     * Whether the learner can open an activity, by both ways Moodle asks.
     *
     * @param \stdClass $page
     * @return bool
     */
    private function is_open(\stdClass $page): bool {
        get_fast_modinfo(0, 0, true);
        $modinfo = get_fast_modinfo($this->course, $this->student->id);
        $cm = $modinfo->get_cm($page->cmid);
        $info = new info_module($cm);
        $text = '';
        $alone = $info->is_available($text, false, $this->student->id, $modinfo);
        $this->assertSame($alone, $info->is_available($text, true, $this->student->id, $modinfo));
        return $alone;
    }

    /**
     * A page opens with the needed result and the needed part of the video.
     */
    public function test_milestones(): void {
        $page = $this->page([$this->data('q'), $this->data('', 'watched', 80)]);
        $student = (int) $this->student->id;
        $this->assertFalse($this->is_open($page));
        milestones::reached($this->h5p->id, $student, 'q', 0.84);
        milestones::reached($this->h5p->id, $student, '', 1);
        $this->assertFalse($this->is_open($page));
        milestones::reached($this->h5p->id, $student, 'q', 0.85);
        $this->assertFalse($this->is_open($page));
        milestones::reached($this->h5p->id, $student, '', null, 0.8);
        $this->assertTrue($this->is_open($page));
        // Somebody else has not reached anything.
        $this->student = $this->getDataGenerator()->create_and_enrol($this->course, 'student');
        $this->assertFalse($this->is_open($page));
    }

    /**
     * The opposite, and an H5P that was deleted.
     */
    public function test_not_and_deleted(): void {
        $this->assertTrue($this->is_open($this->page([$this->data()], tree::OP_NOT_AND)));
        $gone = (object) (['cm' => 0] + (array) $this->data());
        foreach ([tree::OP_AND, tree::OP_NOT_AND] as $operator) {
            $this->assertFalse($this->is_open($this->page([$gone], $operator)));
        }
        milestones::reached($this->h5p->id, (int) $this->student->id, '', 0.9);
        $this->assertFalse($this->is_open($this->page([$this->data()], tree::OP_NOT_AND)));
    }

    /**
     * Descriptions are escaped once and keep the questions of an exam secret.
     */
    public function test_description(): void {
        $page = $this->page([$this->data('q')]);
        $describe = function (int $userid) use ($page): string {
            $this->setUser($userid);
            get_fast_modinfo(0, 0, true);
            $modinfo = get_fast_modinfo($this->course, $userid);
            $information = (new info_module($modinfo->get_cm($page->cmid)))->get_full_information($modinfo);
            return \core_availability\info::format_info($information, $this->course);
        };
        $text = $describe($this->student->id);
        $this->assertStringContainsString('at least 85 % in "Is water &amp; ice the same?', $text);
        $this->assertStringContainsString('Film A &amp; B', $text);
        config::save($this->h5p->id, ['shield' => 1]);
        $text = $describe($this->student->id);
        $this->assertStringNotContainsString('water', $text);
        $this->assertStringContainsString('one question', $text);
        $this->assertStringContainsString('water', $describe(get_admin()->id));
    }

    /**
     * Wrong data are refused, good data come back unchanged.
     */
    public function test_structure(): void {
        $this->assertEquals($this->data('q', 'watched', 1), (new condition($this->data('q', 'watched', 1)))->save());
        foreach ([['cm' => 'x'], ['min' => 0], ['min' => 101], ['kind' => 'y']] as $wrong) {
            try {
                new condition((object) ($wrong + (array) $this->data()));
                $this->fail(json_encode($wrong));
            } catch (\coding_exception $e) {
                $this->assertStringContainsString(array_key_first($wrong), $e->getMessage());
            }
        }
    }

    /**
     * A copy of the course points to its own H5P.
     */
    public function test_course_copy(): void {
        global $CFG;
        require_once($CFG->dirroot . '/course/externallib.php');
        $this->page([$this->data('q')]);
        $copy = \core_course_external::duplicate_course($this->course->id, 'Copy', 'copy', $this->course->category);
        $modinfo = get_fast_modinfo($copy['id']);
        $page = array_values($modinfo->get_instances_of('page'))[0];
        $h5p = array_values($modinfo->get_instances_of('h5pactivity'))[0];
        $this->assertNotEquals($this->h5p->id, $h5p->id);
        $this->assertEquals($h5p->id, json_decode($page->availability)->c[0]->cm);
        $this->assertSame('q', json_decode($page->availability)->c[0]->part);
    }

    /**
     * The form offers the activities of the course, without the one that is edited.
     */
    public function test_form(): void {
        $method = new \ReflectionMethod(frontend::class, 'get_javascript_init_params');
        $method->setAccessible(true);
        [$list] = $method->invoke(new frontend(), $this->course);
        $this->assertSame([(int) $this->h5p->id], array_column($list, 'id'));
        $this->assertSame(['', 'q'], array_column($list[0]['parts'], 'id'));
        $this->assertSame([[]], $method->invoke(new frontend(), $this->course, $this->h5p));
    }
}
