<?php

/** @var yii\web\View $this */

/** @var backend\modules\documents\models\ReportsForm $model */


use common\components\StatusList;
use backend\modules\university\widgets\NestedActiveField;
use common\models\TranslationModel;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$languages = $model->getLanguages();
$editorConfigs = [];
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="post-form">
    <?php $form = ActiveForm::begin([
            'fieldClass' => NestedActiveField::class,
            'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(StatusList::statusOptionsShort()) ?>
                </div>

                <!--                <div class="col-md-6">-->
                <!--                    --><?php //= $form->field($model, 'category_id')->dropDownList($categories ?? []) ?>
                <!--                </div>-->

                <div class="col-md-6">
                    <?= $form->field($model, 'p_id')->dropDownList($parent_list ?? [],
                            [
                                    'prompt' => Yii::t('app', 'parent_category'),
                            ]
                    ) ?>
                </div>


                <div class="col-md-12" id="file-box">
                    <?= $form->field($model, 'reportsFile')->fileInput() ?>
                    <?php if (strlen(trim($model->file))): ?>
                        <p class="mb-0">
                            <a href="<?= $model->file ?>" target="_blank"><?= \Yii::t('app', 'View file') ?>
                                <?= TranslationModel::getTranslation($model, 'en') ?>
                            </a>
                        </p>
                    <?php endif; ?>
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
                                id="lang-tab-<?= Html::encode($language->code) ?>"
                                data-toggle="pill"
                                href="#lang-pane-<?= Html::encode($language->code) ?>"
                                role="tab"
                                aria-controls="lang-pane-<?= Html::encode($language->code) ?>"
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
                            id="lang-pane-<?= Html::encode($language->code) ?>"
                            role="tabpanel"
                            aria-labelledby="lang-tab-<?= Html::encode($language->code) ?>"
                    >
                        <?= $form->field($model, "translations[{$language->code}][title]")
                                ->label(\Yii::t('app', 'Title ({value1})', ['value1' => $language->name]))
                                ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Title in {value1}', ['value1' => $language->name]),
                                ]) ?>


                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->reports === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>