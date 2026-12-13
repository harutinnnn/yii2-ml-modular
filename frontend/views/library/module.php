<?php
$this->params['customHeader'] = '//partial/dynamic-header';
?>
<section class="inner-section">
    <div class="wrap">
        <div class="listing-toolbar">
            <div class="filter-group">
                <a href="?year=0">
                    <button class="filter-pill <?= !$yearFilter ? 'active' : '' ?>"><?= \common\components\I18n::translate('all') ?></button>
                </a>
                <?php foreach ($years as $year): ?>
                    <a href="?year=<?= $year ?>">
                        <button class="filter-pill <?= $yearFilter == $year ? 'active' : '' ?>"><?= $year ?></button>
                    </a>
                <?php endforeach; ?>
            </div>
            <input class="search-mini" placeholder="Որոնել">
        </div>

        <?php use common\models\TranslationModel;

        if (isset($libraryItems) && !empty($libraryItems)): ?>
            <?php foreach ($libraryItems as $i => $libraryItem): ?>

                <div class="publication">
                    <small><?= $libraryItem->year ?> · ՀՊՏՀ</small>
                    <h4><?= TranslationModel::getTranslation($libraryItem, Yii::$app->globalData->lang) ?></h4>
                    <p class="body-copy" style="font-size:14px">
                        <?= TranslationModel::getTranslation($libraryItem, Yii::$app->globalData->lang, 'text') ?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<section class="rich-photo-section">
    <div class="wrap">
        <div class="publication-showcase">
            <div class="publication-photo"><img src="/images/editorial/reading-students.jpg" alt="ՀՊՏՀ գրադարան">
            </div>
            <div>
                <div class="eyebrow red">Հրատարակություններ</div>
                <h2 class="display-inner">Գիտական միտքը՝ ընթերցվող և հասանելի ձևով</h2>
                <div class="cover-grid">
                    <div class="fake-cover"><small>ՀՊՏՀ գիտական հանդես</small><strong>Տնտեսություն և
                            հասարակություն</strong><span>2026 · №2</span></div>
                    <div class="fake-cover"><small>Research papers</small><strong>Applied Economics
                            Review</strong><span>Vol. 14</span></div>
                    <div class="fake-cover"><small>Հետազոտություն</small><strong>Հայաստանի տնտեսության
                            դիտարկումներ</strong><span>2026</span></div>
                </div>
            </div>
        </div>
    </div>
</section>