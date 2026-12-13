<?php

/** @var common\models\JournalNumbers $number */
/** @var common\models\Journal $journal */

/** @var common\models\JournalArticles $article */

use common\components\I18n;
use common\models\TranslationModel;
use yii\helpers\Inflector;

$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
?>
<article>
    <div class="eyebrow"><?= I18n::translate('research_article') ?></div>
    <h1 style="font:52px Georgia,serif">
        <?= TranslationModel::getTranslation($article, Yii::$app->globalData->lang) ?>
    </h1>
    <p class="meta">
        <?php
        $authorsLcp = $journal->authors;

        $authors = [];
        if (!empty($authorsLcp)) {
            foreach ($authorsLcp as $author) {
                if (isset($author->author->first_name)) {
                    $authors[] = $author->author->first_name . ' ' . $author->author->last_name;
                }
            }
        }
        ?>

        <?= implode(' · ', $authors) ?> ·
        DOI:<?= $journal->doi_prefix ?>/<?= $article->doi ?>
    </p>
    <div class="module-tabs">
        <span class="pill">
            <?= I18n::translate('received') ?> <?= date('d.m.Y', strtotime($article->received_at)) ?>
        </span>
        <span class="pill">
            <?= I18n::translate('accepted') ?> <?= date('d.m.Y', strtotime($article->accepted_at)) ?>
        </span>
        <span class="pill">
            <?= I18n::translate('published') ?> <?= date('d.m.Y', strtotime($article->published_at)) ?>
        </span>
    </div>
    <section class="module-section">
        <h2><?= I18n::translate('abstract') ?></h2>
        <p>
            <?= TranslationModel::getTranslation($article, Yii::$app->globalData->lang, 'abstract') ?>

        </p>
        <p>
            <strong><?= I18n::translate('keywords') ?></strong>
            <?= $article->keywords ?>
        </p>
    </section>

    <section class="module-section">
        <a class="btn"
           href="/<?= Yii::$app->globalData->lang ?>/journals/article/online-view/<?= $number->number ?>/<?= Inflector::slug(TranslationModel::getTranslation($article,Yii::$app->globalData->lang)) . '-' . $article->id ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
            <?= I18n::translate('read_online') ?>
        </a>
        <a class="btn secondary" href="journal-article.html">
            <?= I18n::translate('download_PDF') ?>
        </a>
    </section>
</article>
