<?php


use common\components\I18n;
use common\models\TranslationModel;
use yii\web\View;
use yii\widgets\ActiveForm;

$this->registerCssFile('@web/css/spec-modules.css');

$this->params['customHeader'] = '/room-booking/nav';
?>

    <main class="module-main">
        <section class="module-hero">
            <div>
                <div class="eyebrow">
                    <?= I18n::translate('resource_management') ?>
                </div>
                <h1><?= I18n::translate('classroom_booking') ?></h1>
                <p>
                    <?= I18n::translate('room_booking_header_text') ?>
                </p>
            </div>
            <div class="status-box">
                <strong><?= $roomsCount ?? 0 ?> <?= I18n::translate('available') ?></strong>
                <span><?= I18n::translate('today') ?> · 14:00-16:00</span>
            </div>
        </section>

        <form class="filters">
            <label class="field">
                <?= I18n::translate('date') ?>
                <input type="date" id="book-date-filter" value="<?= date('Y-m-d') ?>">
            </label>
            <label class="field">
                <?= I18n::translate('start') ?>
                <input type="time" id="book-time-filter" value="<?= date('H:i') ?>">
            </label>
            <label class="field">
                <?= I18n::translate('duration') ?>
                <select id="book-duration-filter">
                    <?php for ($i = 1; $i <= 12; $i++): ?>
                        <option value="<?= $i ?>"><?= $i ?> <?= I18n::translate('time') ?></option>
                    <?php endfor; ?>
                </select>
            </label>
        </form>
        <section class="module-section" id="rooms-container">

            <?= $this->render('//room-booking/rooms', ['rooms' => $rooms ?? []]) ?>

        </section>

        <section class="module-section" id="bookingForm">
            <h2><?= I18n::translate('new_booking') ?></h2>
            <?php $form = ActiveForm::begin([
                    'action' => '#bookingForm',
                    'options' => [
                            'class' => 'login-form',
                    ],
                    'fieldConfig' => [
                            'template' => "{input}\n{hint}\n{error}",
                            'options' => [
                                    'class' => 'field-wrapper',
                            ],
                    ]
            ]); ?>
            <div class="form-grid">
                <label class="field">
                    <?= I18n::translate('classroom') ?>
                    <?= $form->field($model, 'room_id')->dropDownList($roomsList ?? []); ?>
                </label>
                <label class="field">
                    <?= I18n::translate('booking_person_department') ?>
                    <?= $form->field($model, 'book_owner')->textInput()->label(false) ?>
                </label>
                <label class="field">
                    <?= I18n::translate('event_or_purpose') ?>
                    <?= $form->field($model, 'purpose_of_use_or_name')->textInput()->label(false) ?>
                </label>
                <label class="field">
                    <?= I18n::translate('start') ?>
                    <?= $form->field($model, 'date_start')->textInput(['type' => 'datetime-local'])->label(false) ?>
                </label>
                <label class="field">
                    <?= I18n::translate('end') ?>
                    <?= $form->field($model, 'date_end')->textInput(['type' => 'datetime-local'])->label(false) ?>
                </label>
                <label class="field">
                    <?= I18n::translate('equipment') ?>
                    <?= $form->field($model, 'purpose_of_use_or_name')->textInput(['placeholder' => 'Տեսաձայնային պահանջներ'])->label(false) ?>
                </label>
            </div>
            <button class="btn" type="submit">
                <?= I18n::translate('submit_booking') ?>
            </button>
            <?php if (Yii::$app->session->hasFlash('success_room_booking_confirmation')): ?>
                <div class="notice">
                    <?= I18n::translate('room_booking_confirmation') ?>
                </div>
            <?php endif; ?>
            <?php ActiveForm::end(); ?>
        </section>
    </main>


<?php


$lang = Yii::$app->globalData->lang;

$this->registerJs(<<<JS
    let _lang = "$lang";
JS, \yii\web\View::POS_END);
$this->registerJsFile('@web/js/room-booking.js', [
        'position' => View::POS_END,
        'depends' => [\yii\web\JqueryAsset::class],
]);
?>