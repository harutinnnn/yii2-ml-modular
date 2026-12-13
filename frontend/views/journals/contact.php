<?php

/** @var frontend\models\JournalContactForm $model */

use common\components\I18n;
use yii\widgets\ActiveForm;

?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= I18n::translate('contact') ?></div>
        <h1><?= I18n::translate('editorial_office_and_submission') ?></h1>
        <p>
            <?= Yii::$app->globalData->settings['journal_contact_email'] ?> ·
            <?= Yii::$app->globalData->settings['journal_contact_phone'] ?> ·
            <?= I18n::translate('library_address') ?>
        </p>
    </div>
    <div class="status-box">
        <strong><?= I18n::translate('response_within_5_days') ?></strong>
        <span><?= I18n::translate('preliminary_technical_check') ?></span>
    </div>
</section>
<section id="submission" class="module-section">

    <h2><?= I18n::translate('submit_an_article') ?></h2>
    <?php $form = ActiveForm::begin([
            'action' => '#submission',
            'options' => [
                    'enctype' => 'multipart/form-data',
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
        <label class="field">
            <?= I18n::translate('full_name') ?>
            <?= $form->field($model, 'full_name')->textInput(['id' => 'full_name'])->label(false) ?>
        </label>
        <label class="field">
            <?= I18n::translate('email') ?>
            <?= $form->field($model, 'email')->textInput(['id' => 'email'])->label(false) ?>
        </label>
        <label class="field">
            ORCID
            <?= $form->field($model, 'orcid')->textInput(['id' => 'orcid'])->label(false) ?>
        </label>
        <label class="field">
            <?= I18n::translate('article_title') ?>
            <?= $form->field($model, 'article_title')->textInput(['id' => 'article_title'])->label(false) ?>
        </label>
        <label class="field">
            <?= I18n::translate('language') ?>
            <?= $form->field($model, 'language')->dropDownList(
                    Yii::$app->globalData->languages
            )->label(false) ?>

        </label>
        <label class="field">
            <?= I18n::translate('manuscript') ?>
            <?= $form->field($model, 'uploadFile')->fileInput(['accept' => '.pdf,.doc,.docx'])->label(false) ?>
        </label>
    </div>

    <label class="flex" style="gap:5px">

        <?= $form->field($model, 'accept')->checkbox([
                'label' => false,
        ])->label(false) ?>
        <?= I18n::translate('journal_submit_agreement') ?>
    </label>
    <p>
        <button class="btn" type="submit"><?= I18n::translate('submit') ?></button>
    </p>
    <?php if (Yii::$app->session->hasFlash('contactFormSubmitted')): ?>
        <div class="notice">
            <?= I18n::translate('journal_contact_succes_message') ?>
        </div>
    <?php endif; ?>
    <?php ActiveForm::end(); ?>
</section>
