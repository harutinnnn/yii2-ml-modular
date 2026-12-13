<?php

use common\components\I18n;
use common\models\TranslationModel;
use yii\helpers\Inflector;

$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);

?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= I18n::translate('archive') ?></div>
        <h1><?= I18n::translate('issues_by_year') ?></h1>
        <p><?= str_replace('{journal}', $title, I18n::translate('jouornal_archive_header_text')) ?></p></div>
    <div class="status-box">
        <strong><?= $years ?? 0 ?> <?= I18n::translate('year') ?></strong>
        <span><?= count($numbers ?? []) ?> <?= I18n::translate('issue') ?></span>
    </div>
</section>
<form class="filters" data-filter="[data-issue]">
    <label class="field">
        <?= I18n::translate('keyword') ?>
        <input name="q" type="search">
    </label>
    <label class="field">
        Տարի
        <select name="year">
            <option><?= I18n::translate('all') ?></option>
            <option>2026</option>
            <option>2025</option>
        </select>
    </label>

</form>

<section class="module-section">
    <div class="cards">

        <?php if (isset($numbers) && !empty($numbers)) : ?>
            <?php foreach ($numbers as $i => $number): ?>

                <article class="panel" data-issue data-year="<?= $number->year ?>">
                    <?php if ($i == 0): ?>
                        <span class="badge"><?= I18n::translate('latest') ?></span>
                    <?php endif; ?>
                    <h3><?= $number->year ?> · N<?= $number->number ?></h3>
                    <p><?= $articlesCount[$number->id] ?? 0 ?> <?= I18n::translate('article') ?></p>
                    <?php if (isset($articlesCount[$number->id]) && $articlesCount[$number->id] > 0): ?>
                        <a class="btn"
                           href="/<?= Yii::$app->globalData->lang ?>/journals/archived-articles/<?= $number->number ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                            <?= I18n::translate('open_issue') ?>
                        </a>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</section>
