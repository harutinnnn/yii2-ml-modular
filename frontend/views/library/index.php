<?php

use common\components\I18n;
use common\components\UrlHelper;
use common\models\TranslationModel;

?>
<main class="module-main">
    <section class="module-hero">
        <div>
            <div class="eyebrow"><?= I18n::translate('library_module') ?></div>
            <h1><?= I18n::translate('centralized_access_to_knowledge') ?></h1>
            <p><?= I18n::translate('library_module_header_text') ?></p>
        </div>
        <div class="status-box">
            <strong><?= I18n::translate('library_working_times') ?></strong>
            <span>
                <?= Yii::$app->globalData->settings['library_email_address'] ?> ·
                <?= I18n::translate('library_address') ?></span>
        </div>
    </section>
    <section id="digital" class="module-section"><h2><?= I18n::translate('digital_library') ?></h2>
        <div class="cards">
            <?php
            if (isset($libraryModules) && !empty($libraryModules)): ?>
                <?php foreach ($libraryModules as $i => $libraryModule): ?>
                    <div class="panel">
                        <h3><?= TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang) ?></h3>
                        <?= TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang, 'text') ?>
                        <a class="btn secondary"
                           href="/<?= Yii::$app->globalData->lang ?>/digital-library/<?= $libraryModule->slug ?>">
                            <?= I18n::translate('open') ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </section>
    <section id="resources" class="module-section"><h2><?= I18n::translate('online_resources') ?></h2>
        <ul class="checklist">
            <?php if (isset($onlineResources) && !empty($onlineResources)): ?>
                <?php foreach ($onlineResources as $onlineResource): ?>
                    <li>
                        <a href="<?= $onlineResource->url ?>" target="_blank" class="clean-url">
                            <?= TranslationModel::getTranslation($onlineResource, Yii::$app->globalData->lang) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>

        </ul>
    </section>
    <section id="services" class="module-section">
        <h2><?= I18n::translate('online_services') ?></h2>
        <div class="cards">
            <?php if (isset($onlineServices) && !empty($onlineServices)): ?>
                <?php foreach ($onlineServices as $onlineService): ?>
                    <div class="panel">
                        <h3><?= TranslationModel::getTranslation($onlineService, Yii::$app->globalData->lang) ?></h3>
                        <p><?= TranslationModel::getTranslation($onlineService, Yii::$app->globalData->lang, 'text') ?></p>
                        <a class="btn secondary"
                           target="<?= !UrlHelper::checkUrlTarget($onlineService->url) ? '_blank' : '_self' ?>"
                           href="/<?= Yii::$app->globalData->lang ?>/digital-library/<?= $onlineService->url ?>">
                            <?= I18n::translate('open') ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </section>
    <section id="users" class="module-section">
        <h2><?= I18n::translate('for_users') ?></h2>
        <p><?= I18n::translatePlural('comprehensive_guidelines_students', Yii::$app->globalData->lang) ?></p>
    </section>

    <section id="about" class="module-section">
        <h2>
            <?= I18n::translate('about_the_library') ?>
        </h2>
        <p>
            <?= I18n::translate('library_history_services_rules') ?>
        </p>
        <div>
            <div class="library-info-block">
                <div class="library-info-block-item">

                    <h3>
                        <?= I18n::translate('social_media') ?>
                    </h3>

                    <div class="library-info-block-items">
                        <?php if (isset(Yii::$app->globalData->settings['library_social_facebook'])): ?>
                            <a href="<?= Yii::$app->globalData->settings['library_social_facebook'] ?>" target="_blank">Facebook</a>
                        <?php endif; ?>
                        <?php if (isset(Yii::$app->globalData->settings['library_social_twitter'])): ?>
                            <a href="<?= Yii::$app->globalData->settings['library_social_twitter'] ?>" target="_blank">Twitter</a>
                        <?php endif; ?>
                        <?php if (isset(Yii::$app->globalData->settings['library_social_insta'])): ?>
                            <a href="<?= Yii::$app->globalData->settings['library_social_insta'] ?>" target="_blank">Instagram</a>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>

        <a class="btn secondary" href="/<?= Yii::$app->globalData->lang ?>/contact?contact=map#map">
            <?= I18n::translate('map') ?>
        </a>
    </section>
</main>