<?php

use common\components\I18n;
use common\models\TranslationModel;


$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
$desc = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang, 'description');

?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= $title ?></div>
        <h1><?= I18n::translate('about_the_journal') ?></h1>
        <p>
            <?= strip_tags($desc) ?>
        </p>
    </div>
    <div class="status-box">
        <strong><?= I18n::translate('open_access') ?></strong>
        <span><?= I18n::translate('peer_reviewed') ?> · DOI · <?= I18n::translate('4_issues_per_year') ?></span>
    </div>
</section>
<nav class="module-tabs">
    <a href="#mission"><?= I18n::translate('aim_and_vision') ?></a>
    <a href="#board"><?= I18n::translate('editorial_board') ?></a>
    <a href="#policies"><?= I18n::translate('policies') ?></a>
    <a href="#indexing"><?= I18n::translate('indexing') ?></a>
</nav>

<?php if (isset($JOURNAL_PURPOSE_AND_VISION) && !empty($JOURNAL_PURPOSE_AND_VISION)): ?>
    <section id="mission" class="module-section">
        <h2><?= TranslationModel::getTranslation($JOURNAL_PURPOSE_AND_VISION, Yii::$app->globalData->lang) ?></h2>
        <p>
            <?= strip_tags(TranslationModel::getTranslation($JOURNAL_PURPOSE_AND_VISION, Yii::$app->globalData->lang, 'content')) ?>
        </p>
    </section>
<?php endif; ?>

<section id="board" class="module-section">
    <h2><?= I18n::translate('editorial_board_and_sections') ?></h2>
    <div class="cards">

        <?php if (isset($JOURNAL_EDITOR_IN_CHIEF) && !empty($JOURNAL_EDITOR_IN_CHIEF)): ?>
            <div class="panel">
                <h3><?= TranslationModel::getTranslation($JOURNAL_EDITOR_IN_CHIEF, Yii::$app->globalData->lang) ?></h3>
                <?= strip_tags(TranslationModel::getTranslation($JOURNAL_EDITOR_IN_CHIEF, Yii::$app->globalData->lang, 'content')) ?>
            </div>
        <?php endif; ?>

        <?php if (isset($JOURNAL_INTERNATIONAL_COUNCIL) && !empty($JOURNAL_INTERNATIONAL_COUNCIL)): ?>
            <div class="panel">
                <h3><?= TranslationModel::getTranslation($JOURNAL_INTERNATIONAL_COUNCIL, Yii::$app->globalData->lang) ?></h3>
                <?= strip_tags(TranslationModel::getTranslation($JOURNAL_INTERNATIONAL_COUNCIL, Yii::$app->globalData->lang, 'content')) ?>
            </div>
        <?php endif; ?>


        <?php if (isset($JOURNAL_HEADINGS) && !empty($JOURNAL_HEADINGS)): ?>
            <div class="panel">
                <h3><?= TranslationModel::getTranslation($JOURNAL_HEADINGS, Yii::$app->globalData->lang) ?></h3>
                <?= strip_tags(TranslationModel::getTranslation($JOURNAL_HEADINGS, Yii::$app->globalData->lang, 'content')) ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if (isset($JOURNAL_PUBLICATION_POLICIES) && !empty($JOURNAL_PUBLICATION_POLICIES)): ?>
    <section id="policies" class="module-section">
        <h2><?= TranslationModel::getTranslation($JOURNAL_PUBLICATION_POLICIES, Yii::$app->globalData->lang) ?></h2>
        <?= TranslationModel::getTranslation($JOURNAL_PUBLICATION_POLICIES, Yii::$app->globalData->lang, 'content') ?>
    </section>
<?php endif; ?>

<?php if (isset($JOURNAL_INDEXING) && !empty($JOURNAL_INDEXING)): ?>
    <section id="indexing" class="module-section">
        <h2><?= TranslationModel::getTranslation($JOURNAL_INDEXING, Yii::$app->globalData->lang) ?></h2>
        <?= TranslationModel::getTranslation($JOURNAL_INDEXING, Yii::$app->globalData->lang, 'content') ?>

    </section>
<?php endif; ?>
