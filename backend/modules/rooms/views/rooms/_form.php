<?php

/** @var yii\web\View $this */

/** @var backend\modules\rooms\models\RoomsForm $model */

use common\components\StatusList;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Url;

$languages = $model->getLanguages();
$editorConfigs = [];
$uploadImageUrl = Url::to(['upload-image']);
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="statuse-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(StatusList::statusOptionsShort()) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'pos')->textInput(['type' => 'number']) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'capacity')->textInput(['type' => 'number']) ?>
                </div>
            </div>
            <div class="row">
                <?= $form->field($model, 'imageFile')->fileInput() ?>
                <?php if ($model->img): ?>
                    <p class="mb-0"><img src="<?= Html::encode($model->img) ?>" alt="" style="max-height: 100px;"></p>
                <?php endif; ?>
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

                        <?= $form->field($model, "translations[{$language->code}][building]")
                                ->label(\Yii::t('app', 'Building ({value1})', ['value1' => $language->name]))
                                ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Building in {value1}', ['value1' => $language->name]),
                                ]) ?>

                        <?= $form->field($model, "translations[{$language->code}][equipment]")
                                ->label(\Yii::t('app', 'Equipment ({value1})', ['value1' => $language->name]))
                                ->textarea([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Equipment in {value1}', ['value1' => $language->name]),
                                ]) ?>


                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->status === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>