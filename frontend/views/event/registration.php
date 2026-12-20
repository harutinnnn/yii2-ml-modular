<?php

use common\components\I18n;
use common\components\UrlHelper;
use common\components\UserRoles;
use common\models\TranslationModel;
use yii\widgets\ActiveForm;

$this->params['hideMainHeader'] = true;
$this->params['topHeader'] = true;
$this->registerCssFile("/css/spec-modules.css");

$userType = Yii::$app->session->get('userType');

if ($userType == UserRoles::ADMINISTRATIVE_STAFF) {
    $userType = 'teacher';
}

?>

<header class="module-header"><a href="/<?= Yii::$app->globalData->lang ?>/events/view/<?= $event->id ?>">
        ← <?= I18n::translate('at_the_event') ?></a>
    <nav>
        <a href="/<?= Yii::$app->globalData->lang ?>/events"><?= I18n::translate('calendar') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/notifications/<?= $userType ?>"><?= I18n::translate('notifications') ?></a>
    </nav>

    <span>
                         <?php

                         $currentUrl = Yii::$app->request->url;


                         $langList = [];
                         foreach (Yii::$app->globalData->languages as $langCode => $langTitle) {

                             if (isset(Yii::$app->globalData->customLanguageSLugs[$langCode])) {


                                 if ($langCode == Yii::$app->globalData->lang) {
                                     $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<span class="active">' . strtoupper($langCode) . '</span>';
                                 } else {
                                     $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<a href="' . Yii::$app->globalData->customLanguageSLugs[$langCode] . '">' . strtoupper($langCode) . '</a>';
                                 }

                             } else {

                                 $newUrl = UrlHelper::findAndChangeUrlLang($currentUrl, $langCode);

                                 $isActive = '';
                                 if ($langCode == Yii::$app->globalData->lang) {
                                     $langList[$langCode] = '<span class="active">' . strtoupper($langCode) . '</span>';
                                 } else {
                                     $langList[$langCode] = '<a href="' . $newUrl . '">' . strtoupper($langCode) . '</a>';
                                 }
                             }
                         }
                         ?>
                         <?= implode(' · ', $langList) ?>
    </span>
</header>

<main class="module-main">
    <section class="module-hero">
        <div>
            <div class="eyebrow">
                <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang) ?>
            </div>
            <h1><?= I18n::translate('registration_for_participation') ?></h1>
            <p>
                <?= date('d.m.Y', strtotime($event->date)) ?> ·
                <?= substr($event->time, 0, 5) ?> ·
                <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang, 'place') ?>
            </p>
        </div>
        <div class="status-box">


            <?php if ($event->event_places > 0): ?>
                <?php
//                $freePlaces = $event->event_places - $applicantsCount;
                $freePlaces = $applicantsCount;
                if ($freePlaces > $event->event_places) {
                    $freePlaces = $event->event_places;
                }
                ?>
                <strong><?= $freePlaces . '/' . $event->event_places ?> տեղ</strong>

            <?php else: ?>

            <?php endif; ?>
            <span>
                <?= I18n::translate('registration_closes') ?>
                <?= date('d.m.Y H:i', strtotime($event->registration_close_date)) ?>
            </span>
        </div>
    </section>

    <section class="module-section">

        <?php if (
                ($event->event_places > 0 && $event->event_places - $applicantsCount == 0)
        ): ?>

            <div class="notice">
                <?= I18n::translate('all_places_for_thie_event_already_taken') ?>
            </div>

        <?php endif; ?>


        <?php $form = ActiveForm::begin([
                'options' => [
                        'class' => '',
                ],
                'fieldConfig' => [
                        'template' => "{input}\n{hint}\n{error}",
                        'options' => [
                                'class' => 'field-wrapper',
                        ],
                ]
        ]); ?>

        <div class="form-grid">

            <div class="d-none">
                <?= $form->field($model, 'event_id')->hiddenInput()->label(false) ?>
            </div>
            <label class="field">
                <?= I18n::translate('name') ?>
                <?= $form->field($model, 'first_name')->textInput()->label(false) ?>
            </label>

            <label class="field">
                <?= I18n::translate('surname') ?>
                <?= $form->field($model, 'last_name')->textInput()->label(false) ?>
            </label>

            <label class="field">
                <?= I18n::translate('email') ?>
                <?= $form->field($model, 'email')->textInput()->label(false) ?>
            </label>

            <label class="field">
                <?= I18n::translate('phone') ?>
                <?= $form->field($model, 'phone')->textInput()->label(false) ?>
            </label>

        </div>
        <label>
            <?=
            $form->field(
                    $model, 'consent_to_the_processing_of_my_personal_data')
                    ->checkbox(
                            [
                                    'label' => I18n::translate('consent_to_the_processing_of_my_personal_data')
                            ]
                    )
            ?>
        </label>
        <p>
            <button class="btn" type="submit"><?= I18n::translate('register') ?></button>
        </p>
        <?php if (Yii::$app->session->hasFlash('success_registered')): ?>
            <div class="notice">
                <?= I18n::translate('event_registration_success_message') ?>
            </div>
        <?php endif; ?>

        <?php ActiveForm::end(); ?>

        <!--        --><?php //if (
        //                $event->event_places == 0 ||
        //                ($event->event_places > 0 && $event->event_places - $applicantsCount > 0)
        //        ): ?>
        <!---->
        <!--        --><?php //else: ?>
        <!---->
        <!--            <div class="notice">-->
        <!--                --><?php //= I18n::translate('all_places_for_thie_event_already_taken') ?>
        <!--            </div>-->
        <!---->
        <!--        --><?php //endif; ?>

    </section>
</main>