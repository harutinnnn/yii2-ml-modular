<?php
/** @var common\models\JournalNumbers $lastNumber */

/** @var common\models\Journal $journal */

use common\components\I18n;
use common\models\TranslationModel;
use yii\helpers\Inflector;


$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= I18n::translate('scientific_journal') ?></div>
        <h1><?= $title ?></h1>
        <p><?= strip_tags(TranslationModel::getTranslation($journal, Yii::$app->globalData->lang, 'description')) ?></p>
    </div>
    <div class="status-box">
        <strong><?= $lastNumber->year ?> · N<?= $lastNumber->number ?></strong>
        <span><?= I18n::translate('latest_number') ?> · <?= count($articles) ?> <?= I18n::translate('article') ?></span>
    </div>
</section>
<section class="module-section">
    <div style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap">
        <div>
            <div class="eyebrow"><?= I18n::translate('latest_number') ?></div>
            <h2>
                <?= I18n::translate('volume') ?> <?= $lastNumber->year ?> · N<?= $lastNumber->number ?>
            </h2>
        </div>
        <a class="btn"
           href="/<?= Yii::$app->globalData->lang ?>/journals/number/<?= $lastNumber->number ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
            <?= I18n::translate('open_issue_page') ?>
        </a>
    </div>
    <form class="filters" data-filter="[data-home-article]">
        <label class="field">
            <?= I18n::translate('search_for_an_article') ?>
            <input name="q" type="search"></label>

    </form>

    <table class="data-table">
        <thead>
        <tr>
            <th><?= I18n::translate('article') ?></th>
            <th><?= I18n::translate('authors') ?></th>
            <th>DOI</th>
        </tr>
        </thead>
        <tbody>
        <?php if (isset($articles) && !empty($articles)): ?>
            <?php foreach ($articles as $article): ?>
                <?php
                $articleTitle = TranslationModel::getTranslation($article, Yii::$app->globalData->lang);
                ?>
                <tr data-home-article>
                    <td>
                        <a href="/<?= Yii::$app->globalData->lang ?>/journals/article/<?= $lastNumber->number ?>/<?= Inflector::slug($articleTitle) . '-' . $article->id ?>/<?= Inflector::slug($title) . '-' . $journal->id ?>">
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
                    <td><?= $journal->doi_prefix ?>/<?= $journal->doi_suffix ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<section class="module-section">
    <div class="cards">
        <div class="panel">
            <h3><?= I18n::translate('about_the_journal') ?></h3>
            <p><?= I18n::translate('about_the_journal_text') ?></p>
            <a href="/<?= Yii::$app->globalData->lang ?>/journals/about/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                Մանրամասներ →
            </a>
        </div>

        <div class="panel">
            <h3><?= I18n::translate('for_authors') ?></h3>
            <p><?= I18n::translate('for_authors_text') ?></p>
            <a href="/<?= Yii::$app->globalData->lang ?>/journals/for-authors/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                Ուղեցույց →
            </a>
        </div>
        <div class="panel">
            <h3><?= I18n::translate('archive') ?></h3>
            <p><?= I18n::translate('archive_text') ?></p>
            <a href="/<?= Yii::$app->globalData->lang ?>/journals/archive/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                Դիտել →
            </a>
        </div>
    </div>
</section>
