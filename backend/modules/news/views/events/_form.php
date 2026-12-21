<?php

/** @var yii\web\View $this */

/** @var backend\modules\news\models\EventsForm $model */

use common\components\StatusList;
use common\helpers\EditorJsHelper;
use common\models\Events;
use kartik\datetime\DateTimePicker;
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
    <?php $form = ActiveForm::begin(['id' => 'events-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(StatusList::statusOptionsShort()) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'registration_closed')->dropDownList(StatusList::statusOpenClosed()) ?>
                </div>
            </div>


            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, 'date')->widget(DateTimePicker::class, [
                            'options' => [
                                    'class' => 'form-control',
                                    'autocomplete' => 'off',
                                    'placeholder' => \Yii::t('app', 'Select date'),
                            ],
                            'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd',
                                    'autoclose' => true,
                                    'todayHighlight' => true,
                                    'minView' => 2, // Date only, hide time selection
                                    'startDate' => date('Y-m-d'),
                                    'endDate' => '2050-12-31',
                            ],
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'time')->input('time', [
                            'step' => 60, // 1-minute intervals
                    ]) ?>
                </div>

            </div>

            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, 'registration_close_date')->widget(DateTimePicker::class, [
                            'options' => [
                                    'class' => 'form-control',
                                    'autocomplete' => 'off',
                                    'placeholder' => \Yii::t('app', 'Select date and time'),
                            ],
                            'pluginOptions' => [
                                    'format' => 'yyyy-mm-dd hh:ii:ss',
                                    'autoclose' => true,
                                    'todayHighlight' => true,
                                    'showMeridian' => false,
                                    'minuteStep' => 10,
                                    'minView' => 1,
                                    'startDate' =>  date('Y-m-d'),
                                    'endDate' => '2050-12-31',
                            ],
                    ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "event_places")->textInput() ?>
                </div>

            </div>

            <?= $form->field($model, 'imageFile')->fileInput() ?>
            <?php if ($model->image): ?>
                <p class="mb-0"><img src="<?= Html::encode($model->image) ?>" alt="" style="max-height: 100px;"></p>
            <?php endif; ?>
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

                        <?= $form->field($model, "translations[{$language->code}][place]")
                                ->label(\Yii::t('app', 'Place ({value1})', ['value1' => $language->name]))
                                ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Place in {value1}', ['value1' => $language->name]),
                                ]) ?>

                        <div class="row">
                            <div class="col-md-6">
                                <?= $form->field($model, "translations[{$language->code}][organiser]")
                                        ->label(\Yii::t('app', 'Organiser ({value1})', ['value1' => $language->name]))
                                        ->textInput([
                                                'maxlength' => true,
                                                'placeholder' => \Yii::t('app', 'Organiser in {value1}', ['value1' => $language->name]),
                                        ]) ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($model, "translations[{$language->code}][contact]")
                                        ->label(\Yii::t('app', 'Contact ({value1})', ['value1' => $language->name]))
                                        ->textInput([
                                                'maxlength' => true,
                                                'placeholder' => \Yii::t('app', 'Contact in {value1}', ['value1' => $language->name]),
                                        ]) ?>
                            </div>

                            <div class="col-md-6">
                                <?= $form->field($model, "translations[{$language->code}][topic]")
                                        ->label(\Yii::t('app', 'Topic ({value1})', ['value1' => $language->name]))
                                        ->textInput([
                                                'maxlength' => true,
                                                'placeholder' => \Yii::t('app', 'Topic in {value1}', ['value1' => $language->name]),
                                        ]) ?>
                            </div>
                        </div>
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
            <?= Html::submitButton($model->events === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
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
    let syncingEditors = false;
    $('#events-form').on('beforeSubmit', function () {
        if (!syncingEditors) {
            syncingEditors = true;
            Promise.all(editors.map(function ({cancelScheduledSave, saveToInput}) {
                cancelScheduledSave();
                return saveToInput();
            })).then(() => HTMLFormElement.prototype.submit.call(this));
        }

        return false;
    });
JS
);
?>
