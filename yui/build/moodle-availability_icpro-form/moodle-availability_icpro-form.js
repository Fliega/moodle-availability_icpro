YUI.add('moodle-availability_icpro-form', function (Y, NAME) {

/**
 * Form of the condition "H5P milestone".
 *
 * @module moodle-availability_icpro-form
 * @copyright 2026 Fliega {@link https://github.com/Fliega}
 * @license https://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
/* eslint-disable camelcase */ // Moodle asks for this name.
M.availability_icpro = M.availability_icpro || {};

/**
 * @class M.availability_icpro.form
 * @extends M.core_availability.plugin
 */
M.availability_icpro.form = Y.Object(M.core_availability.plugin);

/**
 * H5P activities of the course.
 *
 * @property activities
 * @type Array
 */
M.availability_icpro.form.activities = null;

/**
 * Start the plugin.
 *
 * @method initInner
 * @param {Array} activities Objects with id, name and parts.
 */
M.availability_icpro.form.initInner = function(activities) {
    this.activities = activities;
};

/**
 * Activity by its id.
 *
 * @method find
 * @param {Number} id
 * @return {Object|null}
 */
M.availability_icpro.form.find = function(id) {
    return this.activities.find(function(activity) {
        return activity.id === id;
    });
};

/**
 * Fill the menu of parts.
 *
 * @method showParts
 * @param {Node} node
 * @param {String} chosen
 */
M.availability_icpro.form.showParts = function(node, chosen) {
    var menu = node.one('select[name=part]').getDOMNode();
    var activity = this.find(parseInt(node.one('select[name=cm]').get('value'), 10));
    var known = !chosen;
    menu.options.length = 0;
    Y.each(activity ? activity.parts : [], function(part) {
        // The names are plain text from the package.
        menu.add(new window.Option(part.name, part.id, false, part.id === chosen));
        known = known || part.id === chosen;
    });
    if (activity && !known) {
        // The H5P was replaced. Without this entry, saving the form would ask for the whole activity instead.
        menu.add(new window.Option(M.util.get_string('somepart', 'availability_icpro'), chosen, false, true));
    }
    menu.disabled = !activity;
};

M.availability_icpro.form.getNode = function(json) {
    var text = function(key) {
        return M.util.get_string(key, 'availability_icpro');
    };
    var html = '<label class="me-2">' + text('title') + ' <select name="cm" class="form-select">' +
        '<option value="0">' + M.util.get_string('choosedots', 'moodle') + '</option>';
    Y.each(this.activities, function(activity) {
        // The name was escaped by format_string.
        html += '<option value="' + activity.id + '">' + activity.name + '</option>';
    });
    html += '</select></label> ' +
        '<label class="me-2">' + text('part') + ' <select name="part" class="form-select mw-100"></select></label> ' +
        '<label class="me-2">' + text('kind') + ' <select name="kind" class="form-select">' +
        '<option value="score">' + text('kind_score') + '</option>' +
        '<option value="watched">' + text('kind_watched') + '</option></select></label> ' +
        '<label>' + text('label_min') + ' <input type="text" inputmode="numeric" name="min" size="3" class="form-control"></label>';
    var node = Y.Node.create('<div class="availability-group">' + html + '</div>');

    if (json.cm !== undefined && this.find(json.cm)) {
        node.one('select[name=cm]').set('value', '' + json.cm);
    }
    this.showParts(node, json.part || '');
    node.one('select[name=kind]').set('value', json.kind || 'score');
    node.one('input[name=min]').set('value', json.min === undefined ? 85 : json.min);

    if (!M.availability_icpro.form.addedEvents) {
        M.availability_icpro.form.addedEvents = true;
        var root = Y.one('.availability-field');
        root.delegate('change', function() {
            var group = this.ancestor('.availability-group');
            if (this.get('name') === 'cm') {
                M.availability_icpro.form.showParts(group, '');
            }
            M.core_availability.form.update();
        }, '.availability_icpro select');
        root.delegate('valuechange', function() {
            M.core_availability.form.update();
        }, '.availability_icpro input[name=min]');
    }
    return node;
};

M.availability_icpro.form.fillValue = function(value, node) {
    var min = node.one('input[name=min]').get('value').trim();
    value.cm = parseInt(node.one('select[name=cm]').get('value'), 10);
    value.part = node.one('select[name=part]').get('value') || '';
    value.kind = node.one('select[name=kind]').get('value');
    value.min = /^\d+$/.test(min) ? parseInt(min, 10) : min;
};

M.availability_icpro.form.fillErrors = function(errors, node) {
    var value = {};
    this.fillValue(value, node);
    if (!value.cm) {
        errors.push('availability_icpro:error_activity');
    }
    if (typeof value.min !== 'number' || value.min < 1 || value.min > 100) {
        errors.push('availability_icpro:error_percent');
    }
};


}, '@VERSION@', {"requires": ["base", "node", "event", "moodle-core_availability-form"]});
