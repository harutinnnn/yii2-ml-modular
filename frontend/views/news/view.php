<?php

use common\components\DateHelper;
use common\components\I18n;
use common\helpers\EditorJsHelper;
use common\models\Language;
use common\models\TranslationModel;
use yii\helpers\ArrayHelper;

$this->params['hideMainHeader'] = true;
$this->params['customHeader'] = '//partial/dynamic-header';
$languages = ArrayHelper::map(Language::find()->all(), 'code', 'name');
?>

<section class="inner-section">
    <div class="wrap inner-grid-2">
        <article>
            <?php if ($newsItem): ?>

                <div class="meta-label">
                    <?= date('d', strtotime($newsItem->date)) ?>
                    <?= DateHelper::getMonth($newsItem->date, \Yii::$app->globalData->lang) ?>,
                    <?= date('Y', strtotime($newsItem->date)) ?>
                    · <?= TranslationModel::getTranslation($newsItem->category, Yii::$app->globalData->lang) ?>
                </div>

                <h2 class="display-inner">
                    <?= TranslationModel::getTranslation($newsItem, Yii::$app->globalData->lang) ?>
                </h2>
                <div class="body-copy">
                    <?= EditorJsHelper::render(TranslationModel::getTranslation($newsItem, Yii::$app->globalData->lang, 'text')) ?>
                </div>
            <?php else: ?>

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

            <?php endif; ?>

        </article>

        <aside>
            <?php if (isset($sideMenuList) && !empty($sideMenuList)): ?>
                <div class="meta-label"><?= I18n::translate('quick_links') ?></div>
                <div class="link-list">
                    <?php foreach ($sideMenuList as $sideMenu): ?>

                        <a href="<?= $sideMenu['url'] ?>">
                            <span><?= $sideMenu['title'] ?></span>
                        </a>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>


        </aside>
    </div>
</section>


<section class="rich-photo-section">
    <div class="wrap">
        <div class="eyebrow red">Պատմություններ համալսարանից</div>
        <h2 class="display-inner">Վերջին թեմաները՝ լուսանկարներով</h2>
        <div class="story-grid">
            <?php if (isset($otherNews) && !empty($otherNews)): ?>
                <?php foreach ($otherNews as $newsItem): ?>

                    <article class="story-card">
                        <div class="story-img">
                            <img src="<?= $newsItem->image ?>" alt="Շրջանավարտներ">
                        </div>
                        <div class="story-copy">
                            <small class="meta-label">
                                <?= TranslationModel::getTranslation($newsItem->category, Yii::$app->globalData->lang) ?>
                                Ուսանողներ
                            </small>
                            <h3>
                                <?= TranslationModel::getTranslation($newsItem, Yii::$app->globalData->lang) ?>
                            </h3>
                            <p>
                                <?= TranslationModel::getTranslation($newsItem, Yii::$app->globalData->lang, 'short') ?>
                            </p>
                            <a href="<?= Yii::$app->globalData->lang ?>/news/<?= TranslationModel::getTranslation($newsItem, Yii::$app->globalData->lang, 'slug') ?>">
                                <?= I18n::translate('read_more') ?> →
                            </a>
                        </div>
                    </article>

                <?php endforeach; ?>
            <?php endif; ?>


        </div>
    </div>
</section>