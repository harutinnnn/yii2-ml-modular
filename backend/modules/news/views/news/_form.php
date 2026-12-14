<?php

/** @var yii\web\View $this */

/** @var backend\modules\news\models\NewsForm $model */

use common\helpers\EditorJsHelper;
use common\models\News;
use kartik\select2\Select2;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;
use yii\helpers\Json;
use yii\helpers\Url;
use yii\jui\DatePicker;

$languages = $model->getLanguages();
$editorConfigs = [];
$uploadImageUrl = Url::to(['upload-image']);
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="post-form">
    <?php $form = ActiveForm::begin(['id' => 'news-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">
            <?= $form->field($model, 'status')->dropDownList(News::statusOptions()) ?>
            <?= $form->field($model, 'category_id')->dropDownList($categories ?? []) ?>



            <?= $form->field($model, 'date')->widget(DatePicker::class, [
                    'dateFormat' => 'yyyy-MM-dd',
                    'options' => [
                            'class' => 'form-control',
                            'autocomplete' => 'off',
                    ],
                    'clientOptions' => [
                            'changeMonth' => true,
                            'changeYear' => true,
                            'yearRange' => '1950:2050',
                    ],
            ]) ?>

            <?= $form->field($model, 'imageFile')->fileInput() ?>
            <?php if ($model->image): ?>
                <p class="mb-0"><img src="<?= Html::encode($model->image) ?>" alt="" style="max-height: 100px;"></p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card card-secondary">
            <div class="card-header">
                <h3 class="card-title"><?= \Yii::t('app', 'Tags block') ?></h3>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <?php
                        echo $form->field($model, 'tags')->widget(Select2::class, [
                                'data' => $tags ?? [],
                                'options' => [
                                        'placeholder' => \Yii::t('app', 'Select news tags'),
                                        'multiple' => true,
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
            <?= $form->errorSummary($model) ?>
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

                        <?= $form->field($model, "translations[{$language->code}][short]")
                                ->label(\Yii::t('app', 'Short ({value1})', ['value1' => $language->name]))
                                ->textarea([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Short in {value1}', ['value1' => $language->name]),
                                ]) ?>

                        <?= $form->field($model, "translations[{$language->code}][text]")
                                ->label(\Yii::t('app', 'Text ({value1})', ['value1' => $language->name]))
                                ->hiddenInput(['id' => "post-text-{$language->code}"])
                                ->label(\Yii::t('app', 'Text ({value1})', ['value1' => $language->name])) ?>
                        <div
                                class="border rounded p-3 bg-white js-editorjs-holder"
                                id="editorjs-<?= Html::encode($language->code) ?>"
                                style="min-height: 320px;padding-left: 60px !important;"
                        ></div>
                        <?php
                        $editorConfigs[] = [
                                'holderId' => "editorjs-{$language->code}",
                                'inputId' => "post-text-{$language->code}",
                                'data' => Json::decode(EditorJsHelper::encodeInitialData($model->translations[$language->code]['text'] ?? '')),
                        ];
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->news === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
<?php
$editorConfigsJson = Json::htmlEncode($editorConfigs);
$uploadImageUrlJson = Json::htmlEncode($uploadImageUrl);
$csrfParamJson = Json::htmlEncode($csrfParam);
$csrfTokenJson = Json::htmlEncode($csrfToken);

$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/editorjs@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/header@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/list@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/quote@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/paragraph@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/delimiter@latest', ['position' => \yii\web\View::POS_END]);
$this->registerJsFile('https://cdn.jsdelivr.net/npm/@editorjs/image@latest', ['position' => \yii\web\View::POS_END]);


$this->registerJs(<<<JS
    const configs = {$editorConfigsJson};
    const uploadImageUrl = {$uploadImageUrlJson};
    const csrfParam = {$csrfParamJson};
    const csrfToken = {$csrfTokenJson};
    const editors = [];
JS, \yii\web\View::POS_HEAD);

$this->registerJsFile('/admin/js/js-content-editor.js', ['position' => \yii\web\View::POS_END]);
$this->registerJs(<<<'JS'
    let syncingNewsEditors = false;
    $('#news-form').on('beforeSubmit', function () {
        if (!syncingNewsEditors) {
            syncingNewsEditors = true;
            Promise.all(editors.map(function ({cancelScheduledSave, saveToInput}) {
                cancelScheduledSave();
                return saveToInput();
            })).then(() => HTMLFormElement.prototype.submit.call(this));
        }

        return false;
    });
JS);
?>
