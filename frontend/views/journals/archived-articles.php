<?php

/** @var common\models\JournalNumbers $number */
/** @var common\models\Journal $journal */

use common\components\I18n;
use common\models\TranslationModel;
use yii\helpers\Inflector;


$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= I18n::translate('volume') ?> 2026</div>
        <h1><?= I18n::translate('issue') ?> N<?= $number->number ?></h1>
        <p>
            <?= strip_tags(TranslationModel::getTranslation($journal, Yii::$app->globalData->lang, 'description')) ?>
        </p>
    </div>

    <div class="status-box">
        <strong><?= count($articles) ?> <?= mb_strtolower(I18n::translate('article')) ?></strong>
        <span><?= I18n::translate('published_on') ?> <?= date('d.m.Y', strtotime($number->created_at)) ?></span>
    </div>

</section>
<section class="module-section">
    <h2><?= I18n::translate('table_of_contents') ?></h2>
    <table class="data-table">
        <thead>
        <tr>
            <th><?= I18n::translate('article') ?></th>
            <th><?= I18n::translate('authors') ?></th>
            <th><?= I18n::translate('pages') ?></th>
        </tr>
        </thead>
        <tbody>
        <?php if (isset($articles) && !empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <?php
                $articleTitle = TranslationModel::getTranslation($article, Yii::$app->globalData->lang);
                ?>
                <tr>
                    <td>
                        <a href="/<?= Yii::$app->globalData->lang ?>/journals/article/archived/<?= $number->number ?>/<?= Inflector::slug($articleTitle) . '-' . $article->id ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                            <?= TranslationModel::getTranslation($article, Yii::$app->globalData->lang) ?>
                        </a>
                    </td>
                    <td>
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
                        <?= implode(', ', $authors) ?>

                    </td>
                    <td><?= $article->first_page ?>-<?= $article->last_page ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</section>
