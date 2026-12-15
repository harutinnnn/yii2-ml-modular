<?php

use common\models\TranslationModel;

?>

<section class="inner-section">
    <div class="wrap">
        <div class="accordion">
            <?php
            if (isset($items) && !empty($items)): ?>
                <?php foreach ($items as $i => $item): ?>
                    <details <?= $i == 0 ? 'open' : '' ?>>
                        <summary>
                            <?= TranslationModel::getTranslation($item, Yii::$app->globalData->lang) ?>
                        </summary>
                        <div class="answer">
                            <?= TranslationModel::getTranslation($item, Yii::$app->globalData->lang,'text') ?>
                        </div>
                    </details>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>
    </div>
</section>

