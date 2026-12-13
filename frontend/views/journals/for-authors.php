<?php

use common\components\I18n;
use common\models\TranslationModel;
use yii\helpers\Inflector;

$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= I18n::translate('for_authors') ?></div>
        <h1><?= I18n::translate('guidelines_and_submission') ?></h1>
        <p>
            <?= I18n::translate('jouornal_for_authors_header_text') ?>
        </p>
    </div>
    <div class="status-box">
        <strong>5 <?= I18n::translate('stage') ?></strong>
        <span><?= I18n::translate('stages_text') ?></span></div>
</section>
<section class="module-section"><h2><?= I18n::translate('manuscript_requirements') ?></h2>
    <?php if (isset($JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS) && !empty($JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS)) ?>
    <?php if (isset($JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS) && !empty($JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS)): ?>
        <?= TranslationModel::getTranslation($JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS, Yii::$app->globalData->lang, 'content') ?>
    <?php endif; ?>

    <?php ?>

</section>
<section class="module-section">
    <h2><?= I18n::translate('reference_formatting_guidelines') ?></h2>

    <div class="notice">
        <?php if (isset($JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES) && !empty($JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES)) ?>
        <?= strip_tags(TranslationModel::getTranslation($JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES, Yii::$app->globalData->lang, 'content')) ?>
        <?php ?>
    </div>
</section>
<section class="module-section">
    <h2><?= I18n::translate('submit_an_article') ?></h2>

    <a class="btn"
       href="/<?= Yii::$app->globalData->lang ?>/journals/contact/<?= Inflector::slug($title) . '-' . $journal->id ?>#submission">
        <?= I18n::translate('open_submission_form') ?>
    </a>
</section>
