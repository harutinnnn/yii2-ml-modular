<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>
<nav class="inner-subnav">
    <div class="wrap">
        <a href="#programs">Ծրագրեր</a>
        <a href="admission.html">Ընդունելություն</a>
    </div>
</nav>

<section class="inner-section" id="programs">
    <div class="wrap">
        <div class="listing-toolbar">
            <div class="filter-group">

                <a href="?is_remote=-1">
                    <button class="filter-pill <?= $is_remote == null || $is_remote == -1 ? 'active' : '' ?>"><?= I18n::translate('all') ?></button>
                </a>
                <a href="?is_remote=0">
                    <button class="filter-pill <?= $is_remote != null && $is_remote == 0 ? 'active' : '' ?>"><?= I18n::translate('in_person') ?></button>
                </a>
                <a href="?is_remote=1">
                    <button class="filter-pill <?= $is_remote == 1 ? 'active' : '' ?>"><?= I18n::translate('part_time_education') ?></button>
                </a>
            </div>

        </div>
        <?php

        if (isset($programs) && !empty($programs)): ?>
            <?php foreach ($programs as $i => $program): ?>

                <?php
                $programViewLink = '/' . Yii::$app->globalData->lang . '/education/program/' . $program->id;
                ?>
                <a class="list-row" href="<?= $programViewLink ?>">
                    <div class="date"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                    <div><h3><?= TranslationModel::getTranslation($program, Yii::$app->globalData->lang) ?></h3>
                        <p>
                            <?= TranslationModel::getTranslation($level, Yii::$app->globalData->lang) ?> ·
                            <?php
                            $tmpLanguages = array_intersect_key($languages, array_flip(explode(',', $program->languages)));
                            ?>
                            <?= $program->duration_by_year ?> <?= mb_strtolower(I18n::translate('year')) ?>
                            · <?= implode(' / ', $tmpLanguages) ?></p></div>
                    <span class="arrow">→</span>
                </a>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>