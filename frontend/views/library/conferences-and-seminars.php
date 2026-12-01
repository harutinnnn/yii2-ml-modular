<?php

use common\components\DateHelper;
use common\models\TranslationModel;
use common\components\I18n;
use yii\widgets\LinkPager;

?>
<main>
    <section class="inner-section">
        <div class="wrap">
            <?php

            if (isset($conferencesAndSeminars) && !empty($conferencesAndSeminars)): ?>
                <?php foreach ($conferencesAndSeminars as $conferencesAndSeminar): ?>
                    <?php
                    $url = '/' . Yii::$app->globalData->lang . '/conferences-and-seminars-view/' . $conferencesAndSeminar->id;
                    ?>
                    <a class="list-row" href="<?= $url ?>">
                        <div class="date">
                            <?= date('d', strtotime($conferencesAndSeminar->date)) ?>
                            <?= DateHelper::getMonthsShort($conferencesAndSeminar->date, Yii::$app->globalData->lang) ?>
                        </div>
                        <div>
                            <h3><?= TranslationModel::getTranslation($conferencesAndSeminar,Yii::$app->globalData->lang) ?></h3>
                            <p>
                                <?= TranslationModel::getTranslation($conferencesAndSeminar,Yii::$app->globalData->lang,'topic') ?> ·
                                <?= TranslationModel::getTranslation($conferencesAndSeminar,Yii::$app->globalData->lang,'organiser') ?> ·
                                <?= TranslationModel::getTranslation($conferencesAndSeminar,Yii::$app->globalData->lang,'place') ?>
                            </p>
                        </div>
                        <span class="arrow">→</span>
                    </a>

                <?php endforeach; ?>
            <?php endif; ?>

            <?php
            echo LinkPager::widget([
                    'pagination' => $pagination,
                    'prevPageLabel' => I18n::translate('previous'),
                    'nextPageLabel' => I18n::translate('next'),
                    'maxButtonCount' => 5,
            ]);
            ?>
        </div>

    </section>
</main>