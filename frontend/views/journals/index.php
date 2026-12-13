<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;
use yii\helpers\Inflector; ?>

<section class="inner-section white">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('sections') ?></div>
        <h2 class="display-inner"><?= I18n::translate('journals') ?></h2>
        <div class="cards">
            <?php if (isset($journals) && !empty($journals)): ?>
                <?php foreach ($journals as $i => $journal): ?>
                    <?php
                    $title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
                    ?>
                    <article class="card">
                        <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3>
                            <?= $title ?>
                        </h3>
                        <p>
                            <?= TranslationModel::getTranslation($journal, Yii::$app->globalData->lang, 'description') ?>
                        </p>
                        <a href="/<?= Yii::$app->globalData->lang ?>/journals/detail/<?= Inflector::slug($title) . '-' . $journal->id ?>">
                            <?= I18n::translate('open') ?> →
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>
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
