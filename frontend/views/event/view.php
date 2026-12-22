<?php

use common\components\DateHelper;
use common\components\FileHelper;
use common\components\I18n;
use common\helpers\EditorJsHelper;
use common\models\Language;
use common\models\TranslationModel;
use yii\helpers\ArrayHelper;

$this->params['hideMainHeader'] = true;
$this->params['customHeader'] = '//partial/dynamic-header';
$languages = ArrayHelper::map(Language::find()->all(), 'code', 'name');

$this->registerCssFile('https://cdn.jsdelivr.net/npm/lightbox3@1.4.0/dist/lightbox3.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/lightbox3@1.4.0/dist/lightbox3.min.js');

?>
<section class="inner-section">
    <div class="wrap event-detail-grid">

        <?php if (isset($eventItem) && $eventItem): ?>

            <article>
                <div class="eyebrow red"><?= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang, 'topic') ?></div>
                <br>
<!--                <h1 class="display-inner">--><?php //= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang) ?><!--</h1>-->

                <?php if (isset($eventItem->image)): ?>
                    <img src="<?= $eventItem->image ?>" alt="<?= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang) ?>">
                <?php endif; ?>

                <div class="body-copy">
                    <?= EditorJsHelper::render(TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang, 'text')) ?>
                </div>

                <?php if (isset($eventMediaFiles) && !empty($eventMediaFiles)): ?>
                    <h2><?= I18n::translate('event_media_files') ?></h2>
                    <div class="event-media-files">
                        <?php foreach ($eventMediaFiles as $eventMediaFile): ?>
                            <div class="event-media-file">
                                <?php if (FileHelper::isFileTypeImg($eventMediaFile->file)): ?>
                                    <a href="<?= $eventMediaFile->file ?>"
                                       data-lightbox="mixed">
                                        <img src="<?= $eventMediaFile->file ?>" alt="">
                                    </a>
                                <?php else: ?>
                                    <a href="<?= $eventMediaFile->file ?>" target="_blank">
                                        <img src="<?= FileHelper::getFileTypeIcon(FileHelper::fileType($eventMediaFile->file), $eventMediaFile->file) ?>"
                                             alt="">
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>

            <aside>
                <div class="event-info">
                    <div>
                        <strong><?= I18n::translate('date') ?></strong>
                        <?= date('d', strtotime($eventItem->date)) ?>
                        <?= DateHelper::getMonth($eventItem->date, Yii::$app->globalData->lang) ?>,
                        <?= date('Y', strtotime($eventItem->date)) ?>
                    </div>
                    <div>
                        <strong><?= I18n::translate('time') ?></strong>
                        <?= $eventItem->time ?>
                    </div>
                    <div>
                        <strong><?= I18n::translate('location') ?></strong>
                        <?= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang, 'place') ?>
                    </div>
                    <div>
                        <strong><?= I18n::translate('organizer') ?></strong>
                        <?= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang, 'organiser') ?>
                    </div>
                    <div>
                        <strong><?= I18n::translate('contact') ?></strong>
                        <?= TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang, 'contact') ?>
                    </div>

                    <?php if (!$eventItem->registration_closed): ?>
                        <?php if ($eventItem->registration_close_date > date('Y-m-d H:i:s')): ?>

                            <a href="/<?= Yii::$app->globalData->lang ?>/events/registration/<?= $eventItem->id ?>">
                                <button class="btn-red" style="width:100%;margin-top:20px">
                                    <?= I18n::translate('register_to_participate') ?>
                                </button>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </aside>
        <?php else: ?>

            <div>
                <h2 class="display-inner">
                    <?= I18n::translate('no_content_with_current_language_text') ?>
                </h2>
                <div class="body-copy">
                    <?= I18n::translate('for_example') ?>`

                    <?php if (isset($navLangList) && !empty($navLangList)): ?>
                        <?php foreach ($navLangList as $langKey => $newsSlug): ?>
                            <?php if ($langKey !== Yii::$app->globalData->lang): ?>

                                <a href="<?= $newsSlug ?>"
                                   class="no-content-lang-url"><?= $languages[$langKey] ?>
                                </a>
                            <?php endif; ?>

                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        <?php endif; ?>
    </div>
</section>

<section class="rich-photo-section">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('upcoming_events') ?></div>
        <h2 class="display-inner"><?= I18n::translate('university_in_motion') ?></h2>
        <div class="event-cards-rich">
            <?php if (isset($universityMotion) && !empty($universityMotion)): ?>
                <?php foreach ($universityMotion as $universityMotionItem): ?>
                    <a href="/<?= Yii::$app->globalData->lang ?>/events/view/<?= $universityMotionItem->id ?>">
                        <article class="event-photo-card">
                            <img src="<?= $universityMotionItem->image ?>"
                                 alt="ՀՊՏՀ միջոցառում">
                            <div class="event-over">
                                <span class="event-date-badge">
                                     <?= date('d', strtotime($universityMotionItem->date)) ?>
                                     <?= DateHelper::getMonthsShort($universityMotionItem->date, Yii::$app->globalData->lang) ?>
                                </span>
                                <h3><?= TranslationModel::getTranslation($universityMotionItem, Yii::$app->globalData->lang) ?></h3>
                                <p>
                                    <?= TranslationModel::getTranslation($universityMotionItem, Yii::$app->globalData->lang, 'place') ?>
                                    ·
                                    <?= substr($universityMotionItem->time, 0, 5) ?>
                                </p>
                            </div>
                        </article>
                    </a>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>