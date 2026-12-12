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
                <input type="date" value="2026-08-20">
            </label>
            <label class="field">
                <?= I18n::translate('start') ?>
                <input type="time" value="14:00">
            </label>
            <label class="field">
                <?= I18n::translate('duration') ?>
                <select>
                    <option>1 ժամ</option>
                    <option>2 ժամ</option>
                    <option>3 ժամ</option>
                </select>
            </label>
        </form>
        <section class="module-section">
            <h2><?= I18n::translate('available_classrooms') ?></h2>
            <table class="data-table">
                <thead>
                <tr>
                    <th><?= I18n::translate('classroom') ?></th>
                    <th><?= I18n::translate('building') ?></th>
                    <th><?= I18n::translate('capacity') ?></th>
                    <th><?= I18n::translate('equipment') ?></th>
                    <th><?= I18n::translate('status') ?></th>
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
                                <div style="display: flex;">
                                <span class="badge <?= $room->is_busy ? '' : 'success' ?>">
                                    <?= $room->is_busy ? I18n::translate('busy') : I18n::translate('available') ?>
                                </span>

                                    <div style="margin-left: auto" class="get-room-times"
                                         data-room-id="<?= $room->id ?>">
                                        <i class="fa fa-chevron-down">
                                            See times
                                        </i>
                                    </div>

                                </div>
                            </td>
                        </tr>
                        <tr class="d-none times-<?= $room->id ?> room-times-container">
                            <td colspan="5">
                                <div style="width: 100%" class="room-times">

                                </div>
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


<?php


$lang = Yii::$app->globalData->lang;
$this->registerJs(<<<JS
        
    
    let _lang = "$lang";
   $('.get-room-times').click(function() {
        const id = $(this).attr('data-room-id'); 
        
        $.ajax({
            type: 'GET',
            url: '/'+ _lang + '/room-book-times/'+id,
            dataType: 'json',
            success: function(data) {
            $('.times-'+id).find('.room-times').html('')
            $('.times-'+id).removeClass('d-none')
                $.each(data, function(key, value) {
                    $('.times-'+id).find('.room-times').append(
                        '<div class="room-time-item '+(value.busy ? 'busy':'')+'"><div>'+value.start_time+'–'+value.end_time+'</div><div>' +(value.busy ? 'Busy':'Free' )+'</div></div>'
                    );
                })
            }
        })
  })
    
    
JS, \yii\web\View::POS_END);

?>