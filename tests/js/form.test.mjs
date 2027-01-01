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
 * Form of the condition "H5P milestone", with a small stand-in for the parts of YUI that it uses.
 *
 * @module     availability_icpro/tests
 * @copyright  2026 Fliega {@link http://fliega.com}
 * @license    https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import assert from 'node:assert/strict';
import {readFileSync} from 'node:fs';
import {test} from 'node:test';
import {choose, page, send, text, texts} from './kit/moodle.mjs';

const SOURCE = readFileSync(new URL('../../yui/src/form/js/form.js', import.meta.url), 'utf8');
const ACTIVITIES = [
    {id: 4, name: 'Leaves &amp; roots', parts: [{id: '', name: 'Whole activity'}, {id: 'q1', name: 'Is <b>p<0.05</b> small?'}]},
    {id: 9, name: 'Film', parts: [{id: '', name: 'Whole activity'}]},
];

/** A node of YUI around an element. */
const wrap = (element) => ({
    one: (selector) => wrap(element.querySelector(selector)),
    getDOMNode: () => element,
    get: (name) => element[name],
    set: (name, value) => {
        element[name] = value;
    },
    ancestor: (selector) => wrap(element.closest(selector)),
    delegate: (type, handler, selector) => element.addEventListener(type === 'valuechange' ? 'input' : type, (event) => {
        const target = event.target.closest(selector);
        if (target) {
            handler.call(wrap(target));
        }
    }),
});

/** The form for a stored condition. */
const open = (json) => {
    page('<div class="availability-field"><div class="availability_icpro"></div></div>');
    const seen = {updates: 0};
    const M = {
        util: {'get_string': (key, component) => text(key, component)},
        'core_availability': {plugin: {}, form: {update: () => seen.updates++}},
    };
    const Y = {
        Object: Object.create,
        each: (list, call) => list.forEach(call),
        one: (selector) => wrap(document.querySelector(selector)),
        Node: {create: (html) => {
            const box = document.createElement('div');
            box.innerHTML = html;
            return wrap(box.firstElementChild);
        }},
    };
    new Function('M', 'Y', 'window', SOURCE)(M, Y, window);
    const form = M.availability_icpro.form;
    form.initInner(ACTIVITIES);
    const node = form.getNode(json);
    document.querySelector('.availability_icpro').append(node.getDOMNode());
    return {
        seen,
        field: (name) => document.querySelector(`[name=${name}]`),
        value: () => {
            const value = {};
            form.fillValue(value, node);
            return value;
        },
        errors: () => {
            const errors = [];
            form.fillErrors(errors, node);
            return errors;
        },
    };
};

test('A new condition asks for an activity and proposes 85 percent', () => {
    const form = open({});
    assert.deepEqual(form.value(), {cm: 0, part: '', kind: 'score', min: 85});
    assert.deepEqual(form.errors(), ['availability_icpro:error_activity']);
    assert.equal(form.field('part').disabled, true);
});

test('A stored condition comes back unchanged', () => {
    const stored = {cm: 4, part: 'q1', kind: 'watched', min: 30};
    const form = open(stored);
    assert.deepEqual(form.value(), stored);
    assert.deepEqual(form.errors(), []);
});

test('Names of activities and questions are text', () => {
    open({cm: 4});
    const names = (name) => [...document.querySelectorAll(`[name=${name}] option`)].map((option) => option.textContent);
    assert.deepEqual(names('cm').slice(1), ['Leaves & roots', 'Film']);
    assert.deepEqual(names('part'), ['Whole activity', 'Is <b>p<0.05</b> small?']);
    assert.equal(document.querySelectorAll('option b').length, 0);
});

test('Another activity brings its own parts', () => {
    const form = open({cm: 4, part: 'q1', kind: 'score', min: 85});
    choose(form.field('cm'), '9');
    assert.deepEqual(form.value(), {cm: 9, part: '', kind: 'score', min: 85});
    assert.equal(form.field('part').options.length, 1);
    assert.ok(form.seen.updates > 0);
});

test('A question that is gone after an exchange of the H5P does not turn into the whole activity', () => {
    const stored = {cm: 4, part: 'old', kind: 'score', min: 50};
    const form = open(stored);
    assert.deepEqual(form.value(), stored);
    const menu = form.field('part');
    assert.equal(menu.options[menu.selectedIndex].textContent, texts.somepart);
});

test('A deleted activity has to be chosen again', () => {
    assert.deepEqual(open({cm: 77, part: 'q1', kind: 'score', min: 50}).errors(), ['availability_icpro:error_activity']);
});

test('Only whole numbers from 1 to 100 are taken', () => {
    const form = open({cm: 9, kind: 'score', min: 50});
    for (const [typed, wrong] of [['1', false], [' 100 ', false], ['0', true], ['101', true], ['abc', true], ['', true], ['12.5', true],
        ['-5', true]]) {
        form.field('min').value = typed;
        send(form.field('min'), 'input');
        assert.equal(form.errors().includes('availability_icpro:error_percent'), wrong, typed);
    }
    assert.equal(form.seen.updates, 8);
});
