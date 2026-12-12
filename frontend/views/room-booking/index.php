<?php


use common\components\I18n;
use common\models\TranslationModel;
use yii\widgets\ActiveForm;

$this->registerCssFile('@web/css/spec-modules.css');

$this->params['customHeader'] = '/room-booking/nav';
?>

<main class="module-main">
    <section class="module-hero">
        <div>
            <div class="eyebrow">Ռեսուրսների կառավարում</div>
            <h1>Լսարանների ամրագրում</h1>
            <p>Գտեք ազատ տարածք, բացառեք կրկնակի ամրագրումը և տեղեկացրեք ՏՏ բաժնին տեխնիկական կարիքների մասին։</p></div>
        <div class="status-box"><strong>18 ազատ</strong><span>Այսօր · 14:00-16:00</span></div>
    </section>

    <form class="filters">
        <label class="field">Ամսաթիվ
            <input type="date" value="2026-08-20"></label>
        <label class="field">
            Սկիզբ
            <input type="time" value="14:00">
        </label>
        <label class="field">
            Տևողություն
            <select>
                <option>1 ժամ</option>
                <option>2 ժամ</option>
                <option>3 ժամ</option>
            </select>
        </label>
    </form>
    <section class="module-section">
        <h2>Ազատ լսարաններ</h2>
        <table class="data-table">
            <thead>
            <tr>
                <th>Լսարան</th>
                <th>Մասնաշենք</th>
                <th>Տարողություն</th>
                <th>Սարքավորում</th>
                <th>Կարգավիճակ</th>
            </tr>
            </thead>
            <tbody>
            <?php if (isset($rooms) && !empty($rooms)): ?>
                <?php foreach ($rooms as $room): ?>
                    <tr>
                        <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang) ?></td>
                        <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang, 'building') ?></td>
                        <td><?= $room->capacity ?></td>
                        <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang, 'equipment') ?></td>
                        <td>
                            <!--TODO check by queries date and time-->
                            <span class="badge <?= $room->is_busy ? '' : 'success' ?>">
                                <?= $room->is_busy ? I18n::translate('busy') : I18n::translate('available') ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>

            </tbody>
        </table>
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