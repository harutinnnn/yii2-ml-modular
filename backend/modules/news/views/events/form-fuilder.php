<?php

use yii\helpers\Html;
use yii\helpers\Json;

/** @var yii\web\View $this */
/** @var yii\db\ActiveRecord $event */
/** @var array $fields Existing field definitions, ordered as they should appear. */
/** @var string|null $error Optional server-side validation error. */

$this->title = 'Registration form builder';

$this->registerCss(<<<'CSS'
.efb {max-width: 960px; margin: 0 auto;}
.efb-toolbar, .efb-row-top, .efb-actions {display:flex; align-items:center; flex-wrap:wrap; gap:8px;}
.efb-toolbar {justify-content:space-between; margin-bottom:16px;}
.efb-row {padding:16px; margin:12px 0; border:1px solid #d1d5db; border-radius:9px;}
.efb-row-top {margin-bottom:12px;}
.efb-row-top strong {flex:1;}
.efb-grid {display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px;}
.efb label {display:block; margin:0; font-weight:600;}
.efb .form-control {display:block; width:100%; margin-top:5px; box-sizing:border-box; height:auto;}
.efb-options, .efb-limits {margin-top:12px;}
.efb-options textarea {min-height:85px; resize:vertical;}
.efb-drag {cursor:grab; font-size:18px;}
.efb-row.is-dragging {opacity:.45; border-style:dashed;}
.efb [hidden] {display:none !important;}
.efb-required {margin-top:12px !important; font-weight:400 !important;}
.efb-feedback {margin:12px 0; color:#b91c1c;}
.efb-empty {padding:25px; border:1px dashed #d1d5db; border-radius:9px; text-align:center;}
@media(max-width:600px) {.efb-grid {grid-template-columns:1fr;}}
CSS);
?>

<div class="efb" id="efb">
    <div class="efb-toolbar">
        <button type="button" class="btn btn-success" id="efb-add" disabled>+ Add field</button>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= Html::encode($error) ?></div>
    <?php endif; ?>

    <?= Html::beginForm(['form-builder', 'id' => $event->id], 'post', ['id' => 'efb-form']) ?>
    <?= Html::hiddenInput('fields_json', Json::encode($fields), ['id' => 'efb-json']) ?>

    <div id="efb-fields"></div>
    <p class="efb-empty" id="efb-empty">No fields yet. Click Add field.</p>
    <div class="efb-feedback" role="alert" id="efb-feedback" hidden></div>
    <noscript><p>Enable JavaScript to use the form builder.</p></noscript>

    <?= Html::submitButton('Save form', ['class' => 'btn btn-primary', 'id' => 'efb-save', 'disabled' => true]) ?>
    <?= Html::endForm() ?>

    <!-- One reusable static template; saved labels are assigned with text/value,
         not inserted into HTML. No extra JavaScript library is needed. -->
    <template id="efb-template">
        <section class="efb-row">
            <div class="efb-row-top">
                <button type="button" class="btn btn-default efb-drag" draggable="true"
                        data-action="drag" title="Drag to reorder" aria-label="Drag field to reorder">↕</button>
                <strong data-role="position">Field</strong>
                <button type="button" class="btn btn-default" data-action="up" aria-label="Move up">↑</button>
                <button type="button" class="btn btn-default" data-action="down" aria-label="Move down">↓</button>
                <button type="button" class="btn btn-danger" data-action="remove">Remove</button>
            </div>

            <div class="efb-grid">
                <label>
                    Field name (unique key)
                    <input type="text" class="form-control" data-role="name" required
                           pattern="[a-z][a-z0-9_]{0,49}" maxlength="50"
                           placeholder="full_name" autocomplete="off">
                </label>
                <label>
                    Label
                    <input type="text" class="form-control" data-role="label" required
                           maxlength="200" placeholder="Full name">
                </label>
                <label>
                    Field type
                    <select class="form-control" data-role="type">
                        <option value="text">Text</option>
                        <option value="textarea">Textarea</option>
                        <option value="email">Email</option>
                        <option value="phone">Phone</option>
                        <option value="number">Number</option>
                        <option value="date">Date</option>
                    </select>
                </label>
                <label>
                    Placeholder
                    <input type="text" class="form-control" data-role="placeholder" maxlength="200">
                </label>
            </div>

            <label class="efb-required">
                <input type="checkbox" data-role="required"> Required field
            </label>

            <div class="efb-options" data-section="options" hidden>
                <label>
                    Options (one per line, key|Label)
                    <textarea class="form-control" data-role="options"
                              placeholder="online|Online&#10;in_person|In person"></textarea>
                </label>
            </div>

            <div class="efb-limits" data-section="length" hidden>
                <label>
                    Maximum characters (optional)
                    <input type="number" class="form-control" data-role="max_length"
                           min="1" max="5000" step="1">
                </label>
            </div>

            <div class="efb-grid efb-limits" data-section="number" hidden>
                <label>
                    Minimum (optional)
                    <input type="number" class="form-control" data-role="min" step="any">
                </label>
                <label>
                    Maximum (optional)
                    <input type="number" class="form-control" data-role="max" step="any">
                </label>
            </div>
        </section>
    </template>
</div>

<?php
$js = <<<'JS'
(() => {
    'use strict';

    const form = document.getElementById('efb-form');
    if (!form || form.dataset.initialized) return;
    form.dataset.initialized = 'true';

    const list = document.getElementById('efb-fields');
    const template = document.getElementById('efb-template');
    const hidden = document.getElementById('efb-json');
    const empty = document.getElementById('efb-empty');
    const feedback = document.getElementById('efb-feedback');
    const addButton = document.getElementById('efb-add');
    const saveButton = document.getElementById('efb-save');
    const choices = [];
    // const choices = ['select', 'radio', 'checkbox_list'];
    const textTypes = ['text', 'textarea', 'email', 'phone'];
    let dragging = null;

    const rows = () => Array.from(list.children);
    const control = (row, key) => row.querySelector('[data-role="' + key + '"]');
    const get = (row, key) => control(row, key).value.trim();
    const setError = message => {
        feedback.textContent = message;
        feedback.hidden = !message;
    };

    function updateOrder() {
        const items = rows();
        empty.hidden = items.length > 0;
        addButton.disabled = items.length >= 50;
        items.forEach((row, index) => {
            control(row, 'position').textContent = 'Field ' + (index + 1);
            row.querySelector('[data-action="up"]').disabled = index === 0;
            row.querySelector('[data-action="down"]').disabled = index === items.length - 1;
        });
    }

    function section(row, name, show) {
        const wrapper = row.querySelector('[data-section="' + name + '"]');
        wrapper.hidden = !show;
        wrapper.querySelectorAll('input, textarea, select').forEach(input => {
            input.disabled = !show;
        });
    }

    function updateType(row) {
        const type = get(row, 'type');
        section(row, 'options', choices.includes(type));
        section(row, 'length', textTypes.includes(type));
        section(row, 'number', type === 'number');
        control(row, 'options').required = choices.includes(type);
    }

    function addField(field = {}) {
        const row = template.content.firstElementChild.cloneNode(true);
        for (const key of ['name', 'label', 'type', 'placeholder', 'max_length', 'min', 'max']) {
            control(row, key).value = field[key] ?? (key === 'type' ? 'text' : '');
        }
        if (!control(row, 'type').value) {
            throw new Error('Unsupported saved field type.');
        }
        control(row, 'required').checked = field.required === true || field.required === 1;
        if (field.options && typeof field.options === 'object') {
            control(row, 'options').value = Object.entries(field.options)
                .map(([value, label]) => value + '|' + label).join('\n');
        }

        control(row, 'type').addEventListener('change', () => updateType(row));

        row.querySelector('[data-action="remove"]').addEventListener('click', () => {
            row.remove();
            updateOrder();
        });
        row.querySelector('[data-action="up"]').addEventListener('click', () => {
            if (row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
            updateOrder();
        });
        row.querySelector('[data-action="down"]').addEventListener('click', () => {
            if (row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
            updateOrder();
        });

        // Native desktop drag and drop. Up/down buttons also work on touch devices.
        const handle = row.querySelector('[data-action="drag"]');
        handle.addEventListener('dragstart', event => {
            dragging = row;
            row.classList.add('is-dragging');
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', 'event-form-field');
        });
        handle.addEventListener('dragend', () => {
            row.classList.remove('is-dragging');
            dragging = null;
            updateOrder();
        });
        row.addEventListener('dragover', event => {
            if (!dragging || dragging === row) return;
            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';
        });
        row.addEventListener('drop', event => {
            if (!dragging || dragging === row) return;
            event.preventDefault();
            const bounds = row.getBoundingClientRect();
            const after = event.clientY > bounds.top + bounds.height / 2;
            list.insertBefore(dragging, after ? row.nextElementSibling : row);
            dragging.classList.remove('is-dragging');
            dragging = null;
            updateOrder();
        });

        list.append(row);
        updateType(row);
        updateOrder();
        return row;
    }

    function readOptions(row, label) {
        const options = Object.create(null);
        const lines = control(row, 'options').value.split(/\r?\n/).filter(line => line.trim());
        if (lines.length < 1 || lines.length > 50) {
            throw new Error(label + ': provide 1–50 options.');
        }
        for (const line of lines) {
            const separator = line.indexOf('|');
            const key = (separator < 0 ? '' : line.slice(0, separator)).trim();
            const value = (separator < 0 ? '' : line.slice(separator + 1)).trim();
            if (!/^[a-zA-Z_][a-zA-Z0-9_-]{0,79}$/.test(key) || !value || value.length > 200) {
                throw new Error(label + ': use unique option_key|Label pairs.');
            }
            if (Object.prototype.hasOwnProperty.call(options, key)) {
                throw new Error(label + ': repeated option key ' + key);
            }
            options[key] = value;
        }
        return options;
    }

    function collectFields() {
        const used = new Set();
        return rows().map((row, i) => {
            const name = get(row, 'name');
            const label = get(row, 'label');
            const type = get(row, 'type');
            if (!/^[a-z][a-z0-9_]{0,49}$/.test(name) || !label) {
                throw new Error('Field ' + (i + 1) + ': name and label are required.');
            }
            if (used.has(name)) throw new Error('Duplicate field name: ' + name);
            used.add(name);

            const field = {
                name, label, type,
                placeholder: get(row, 'placeholder'),
                required: control(row, 'required').checked
            };
            if (choices.includes(type)) field.options = readOptions(row, label);
            if (textTypes.includes(type) && get(row, 'max_length') !== '') {
                field.max_length = Number(get(row, 'max_length'));
            }
            if (type === 'number') {
                for (const key of ['min', 'max']) {
                    if (get(row, key) !== '') {
                        const number = Number(get(row, key));
                        if (!Number.isFinite(number)) throw new Error(label + ': invalid number limit.');
                        field[key] = number;
                    }
                }
                if (field.min !== undefined && field.max !== undefined && field.min > field.max) {
                    throw new Error(label + ': minimum must not exceed maximum.');
                }
            }
            return field;
        });
    }

    addButton.addEventListener('click', () => {
        if (rows().length >= 50) return;
        const names = new Set(rows().map(row => get(row, 'name')));
        let n = 1;
        while (names.has('field_' + n)) n++;
        const row = addField({name: 'field_' + n, label: '', type: 'text'});
        control(row, 'label').focus();
    });

    form.addEventListener('submit', event => {
        setError('');
        try {
            hidden.value = JSON.stringify(collectFields());
        } catch (error) {
            event.preventDefault();
            setError(error.message);
        }
    });

    try {
        const saved = JSON.parse(hidden.value);
        if (!Array.isArray(saved) || saved.length > 50) throw new Error('Invalid saved field definition.');
        saved.forEach(addField);
        updateOrder();
        saveButton.disabled = false;
    } catch (error) {
        setError(error.message);
        addButton.disabled = true;
        saveButton.disabled = true;
        list.replaceChildren();
    }
})();
JS;

$this->registerJs($js, \yii\web\View::POS_END);
?>
