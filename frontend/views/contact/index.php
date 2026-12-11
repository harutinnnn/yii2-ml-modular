<?php

/** @var frontend\models\ContactForm $model */

use common\components\I18n;
use common\models\TranslationModel;
use yii\widgets\ActiveForm; ?>


<nav class="inner-subnav">
    <div class="wrap">
        <a href="#contacts"><?= I18n::translate('contacts') ?></a>
        <a href="#map"><?= I18n::translate('map') ?></a>
        <a href="#units"><?= I18n::translate('contact_departments') ?></a>
        <a href="#feedback"><?= I18n::translate('write_to_us') ?></a>
    </div>
</nav>
<section class="inner-section" id="contacts">
    <div class="wrap contact-grid">
        <div>
            <div class="eyebrow red"><?= I18n::translate('main building') ?></div>
            <h2 class="display-inner"><?= I18n::translate('footer_contact_address') ?></h2>
            <div class="facts-list">
                <?php if (isset(Yii::$app->globalData->settings['footer_contact_phone'])): ?>
                    <div>
                        <strong><?= I18n::translate('phone') ?></strong>
                        <span><?= Yii::$app->globalData->settings['footer_contact_phone'] ?></span>
                    </div>
                <?php endif; ?>

                <?php if (isset(Yii::$app->globalData->settings['info_email'])): ?>
                    <div>
                        <strong><?= I18n::translate('email') ?></strong>
                        <span><?= Yii::$app->globalData->settings['info_email'] ?></span>
                    </div>
                <?php endif; ?>

                <div>
                    <strong><?= I18n::translate('working_hours') ?></strong>
                    <span><?= I18n::translate('contact_page_working_hours') ?></span>
                </div>
            </div>
        </div>
        <div class="map-placeholder" id="map">
            <?php if (isset(Yii::$app->globalData->settings['contact_map_data'])): ?>
                <?= Yii::$app->globalData->settings['contact_map_data'] ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="inner-section white" id="units">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('contact_departments') ?></div>
        <h2 class="display-inner"><?= I18n::translate('contacts') ?></h2>
        <div>

            <div class="table-wrap">
                <table class="contact-directory">
                    <thead>
                    <tr>
                        <th><?= I18n::translate('contact_departments') ?></th>
                        <th><?= I18n::translate('phone') ?></th>
                        <th><?= I18n::translate('email') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php if (isset($subdivisions) && !empty($subdivisions)): ?>
                        <?php foreach ($subdivisions as $subdivision): ?>
                            <tr>
                                <th scope="row">
                                    <a href="<?= $subdivision->url ?>">
                                        <?= TranslationModel::getTranslation($subdivision, Yii::$app->globalData->lang) ?>
                                    </a>
                                </th>
                                <td><a href="tel:<?= $subdivision->phone ?>"><?= $subdivision->phone ?></a></td>
                                <td><a href="mailto:<?= $subdivision->email ?>"><?= $subdivision->email ?></a></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<section class="inner-section" id="feedback">
    <div class="wrap inner-grid-2">
        <div>
            <div class="eyebrow red"><?= I18n::translate('feedback') ?></div>
            <h2 class="display-inner"><?= I18n::translate('write_to_us') ?></h2>
            <?php if (Yii::$app->session->hasFlash('contact_email_successfully_sent')): ?>
            <h2>
                <?= I18n::translate('contact_email_successfully_sent') ?>
            </h2>
            <?php endif; ?>
            <?php $form = ActiveForm::begin([
                    'action' => ['?contact=feedback#feedback'],
                    'options' => [
                            'class' => 'form-grid',
                    ],
                    'fieldConfig' => [
                            'template' => "{input}\n{hint}\n{error}",
                            'options' => [
                                    'class' => 'field-wrapper',
                            ],
                    ]
            ]); ?>

            <div class="field">
                <label><?= I18n::translate('name') ?></label>
                <?= $form->field($model, 'name')->textInput(['id' => 'name'])->label(false) ?>
            </div>
            <div class="field">
                <label><?= I18n::translate('email') ?></label>
                <?= $form->field($model, 'email')->textInput(['id' => 'email', 'type' => 'email'])->label(false) ?>
            </div>
            <div class="field full">
                <label><?= I18n::translate('subject') ?></label>
                <?= $form->field($model, 'subject')->textInput(['id' => 'subject'])->label(false) ?>
            </div>
            <div class="field full">
                <label><?= I18n::translate('body') ?></label>
                <?= $form->field($model, 'body')->textarea(['id' => 'body'])->label(false) ?>
            </div>
            <div class="field full">
                <button class="btn-red"><?= I18n::translate('send') ?> →</button>
            </div>
            <?php ActiveForm::end(); ?>
        </div>
        <aside>
            <div class="meta-label"><?= I18n::translate('other_addresses') ?></div>
            <div class="facts-list">
                <div>
                    <?= strip_tags(I18n::translatePlural('other_address_1', Yii::$app->globalData->lang), ['span', 'strong']) ?>
                </div>
                <div>
                    <?= strip_tags(I18n::translatePlural('other_address_2', Yii::$app->globalData->lang), ['span', 'strong']) ?>
                </div>
            </div>
        </aside>
    </div>
</section>