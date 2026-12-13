<?php

use common\models\TranslationModel;

$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
?>

<section class="module-hero">
    <div>
        <div class="eyebrow">Հրապարակումներ</div>
        <h1>Հոդվածների որոնում</h1>
        <p>Վերջին, նախորդ և հատուկ թողարկումների հոդվածներ։</p></div>
    <div class="status-box"><strong>126 հոդված</strong><span>2018-2026</span></div>
</section>
<form class="filters" data-filter="[data-article]"><label class="field">Վերնագիր, հեղինակ կամ բանալի բառ<input
                name="q" type="search"></label><label class="field">Տարի<select>
            <option>Բոլորը</option>
            <option>2026</option>
            <option>2025</option>
        </select></label><label class="field">Թողարկում<select>
            <option>Բոլորը</option>
            <option>Վերջին համար</option>
            <option>Հատուկ թողարկում</option>
        </select></label></form>
<section class="module-section">
    <table class="data-table">
        <thead>
        <tr>
            <th>Հոդված</th>
            <th>Հեղինակներ</th>
            <th>Համար</th>
            <th>DOI</th>
        </tr>
        </thead>
        <tbody>
        <?php

        use yii\helpers\Inflector;

        if (isset($articles) && !empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <?php
                $articleTitle = TranslationModel::getTranslation($article, Yii::$app->globalData->lang);
                ?>
                <tr>
                    <td>
                        <a href="/<?= Yii::$app->globalData->lang ?>/journals/article/<?= $numbers[$article->number_id]->number ?>/<?= Inflector::slug($articleTitle) . '-' . $article->id ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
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
                    <td><?= $numbers[$article->number_id]->year . ' · N' . $numbers[$article->number_id]->number ?></td>
                    <td><?= $article->doi ?>/<?= $journal->doi_prefix ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</section>