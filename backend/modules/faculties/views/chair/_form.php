<?php

/** @var yii\web\View $this */

/** @var backend\modules\faculties\models\ChairsForm $model */

use common\models\Chairs;
use common\widgets\ckeditor\CkEditor;
use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$languages = $model->getLanguages();
?>

<div class="chair-content-form">
    <?php $form = ActiveForm::begin(); ?>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(Chairs::statusOptions()) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'pos') ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'faculty_id')->dropDownList($faculties ?? []) ?>
                </div>
            </div>

            <div class="row">
                <?= $form->field($model, 'imageFile')->fileInput() ?>
                <?php if ($model->image): ?>
                    <p class="mb-0"><img src="<?= Html::encode($model->image) ?>" alt="" style="max-height: 100px;"></p>
                <?php endif; ?>
            </div>
        </div>
    </div>


    <div class="card card-secondary">
        <div class="card-header">
            <h3 class="card-title"><?= \Yii::t('app', 'Educational programs') ?></h3>
        </div>

        <div class="card-body">

            <div class="row">
                <div class="col-md-12">
                    <?php
                    echo $form->field($model, 'programs')->widget(Select2::class, [
                            'data' => $educationalPrograms ?? [],
                            'options' => [
                                    'placeholder' => \Yii::t('app', 'Select program'),
                                    'multiple' => true,
                            ],

                            'pluginOptions' => [
                                    'allowClear' => true,
                            ],
                    ]);
                    ?>
                </div>

                <div class="col-md-12">
                    <?php
                    echo $form->field($model, 'staff')->widget(Select2::class, [
                            'data' => $staff ?? [],
                            'options' => [
                                    'placeholder' => \Yii::t('app', 'Select program'),
                                    'multiple' => true,
                            ],

                            'pluginOptions' => [
                                    'allowClear' => true,
                            ],
                    ]);
                    ?>
                </div>

                <div class="col-md-6">
                    <?php
                    echo $form->field($model, 'head_of_department')->widget(Select2::class, [
                            'data' => $staff ?? [],
                            'options' => [
                                    'placeholder' => \Yii::t('app', 'Select Head of department'),
                                    'multiple' => false,
                            ],

                            'pluginOptions' => [
                                    'allowClear' => true,
                            ],
                    ]);
                    ?>
                </div>
            </div>


        </div>

    </div>

    <div class="card card-outline card-primary">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" role="tablist">
                <?php foreach ($languages as $index => $language): ?>
                    <li class="nav-item">
                        <a
                                class="nav-link <?= $index === 0 ? 'active' : '' ?>"
                                id="chair-lang-tab-<?= Html::encode($language->code) ?>"
                                data-toggle="pill"
                                href="#chair-lang-pane-<?= Html::encode($language->code) ?>"
                                role="tab"
                                aria-controls="chair-lang-pane-<?= Html::encode($language->code) ?>"
                                aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                        >
                            <?= Html::encode(strtoupper($language->code)) ?>: <?= Html::encode($language->name) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content">
                <?php foreach ($languages as $index => $language): ?>
                    <div
                            class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>"
                            id="chair-lang-pane-<?= Html::encode($language->code) ?>"
                            role="tabpanel"
                            aria-labelledby="chair-lang-tab-<?= Html::encode($language->code) ?>"
                    >
                        <?= $form->field($model, "translations[{$language->code}][title]")
                                ->label(\Yii::t('app', 'Title ({value1})', ['value1' => $language->name]))
                                ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Title in {value1}', ['value1' => $language->name]),
                                ]) ?>

                        <?= $form->field($model, "translations[{$language->code}][text]")
                                ->label(\Yii::t('app', 'Text ({value1})', ['value1' => $language->name]))
                                ->widget(CkEditor::class, [
                                        'elfinderController' => ['elfinder', 'filter' => 'image', 'lang' => 'en'],
                                        'clientOptions' => [
                                                'height' => 300,
                                                'toolbar' => [
                                                        ['name' => 'document', 'items' => ['Source']],
                                                        ['name' => 'clipboard', 'items' => ['Undo', 'Redo']],
                                                        ['name' => 'basicstyles', 'items' => ['Bold', 'Italic', 'Underline', 'RemoveFormat']],
                                                        ['name' => 'paragraph', 'items' => ['NumberedList', 'BulletedList', 'Blockquote']],
                                                        ['name' => 'links', 'items' => ['Link', 'Unlink']],
                                                        ['name' => 'insert', 'items' => ['Image', 'Table', 'HorizontalRule', 'SpecialChar']],
                                                        ['name' => 'styles', 'items' => ['Format']],
                                                        ['name' => 'colors', 'items' => ['TextColor', 'BGColor']],
                                                ],
                                        ],
                                ]) ?>

                        <?= $form->field($model, "translations[{$language->code}][about_chair]")
                                ->label(\Yii::t('app', 'About chair ({value1})', ['value1' => $language->name]))
                                ->widget(CkEditor::class, [
                                        'elfinderController' => ['elfinder', 'filter' => 'image', 'lang' => 'en'],
                                        'clientOptions' => [
                                                'height' => 300,
                                                'toolbar' => [
                                                        ['name' => 'document', 'items' => ['Source']],
                                                        ['name' => 'clipboard', 'items' => ['Undo', 'Redo']],
                                                        ['name' => 'basicstyles', 'items' => ['Bold', 'Italic', 'Underline', 'RemoveFormat']],
                                                        ['name' => 'paragraph', 'items' => ['NumberedList', 'BulletedList', 'Blockquote']],
                                                        ['name' => 'links', 'items' => ['Link', 'Unlink']],
                                                        ['name' => 'insert', 'items' => ['Image', 'Table', 'HorizontalRule', 'SpecialChar']],
                                                        ['name' => 'styles', 'items' => ['Format']],
                                                        ['name' => 'colors', 'items' => ['TextColor', 'BGColor']],
                                                ],
                                        ],
                                ]) ?>


                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->chairs === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
