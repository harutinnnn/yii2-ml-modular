<?php

use common\components\I18n;
use common\models\TranslationModel;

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
        Բանալի բառ
        <input name="q" type="search">
    </label>
    <label class="field">
        Տարի
        <select>
            <option>Բոլորը</option>
            <option>2026</option>
            <option>2025</option>
        </select>
    </label>
</form>

<section class="module-section">
    <div class="cards">

        <?php if (isset($numbers) && !empty($numbers)) : ?>
            <?php foreach ($numbers as $i => $number): ?>

                <article class="panel" data-issue>
                    <?php if($i == 0): ?>
                    <span class="badge">Վերջին</span>
                    <?php endif; ?>
                    <h3>2026 · N2</h3>
                    <p>12 հոդված</p>
                    <a class="btn" href="journal-issue.html">
                        Բացել համարը
                    </a>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>

    </div>
</section>
