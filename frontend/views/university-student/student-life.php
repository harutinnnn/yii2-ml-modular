<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>
<section class="inner-section white">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('sections') ?></div>
        <h2 class="display-inner"><?= I18n::translate('opportunities') ?></h2>
        <div class="cards">
            <?php if (isset($pageBlockItems) && !empty($pageBlockItems)): ?>
                <?php foreach ($pageBlockItems as $i => $pageBlockItem): ?>

                    <article class="card">
                        <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3><?= TranslationModel::getTranslation($pageBlockItem, Yii::$app->globalData->lang) ?></h3>
                        <p><?= TranslationModel::getTranslation($pageBlockItem, Yii::$app->globalData->lang, 'text') ?></p>
                        <a href="/<?= TranslationModel::getDisplayTitle($pageBlockItem, 'url') ?>"><?= I18n::translate('open') ?>
                            →</a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>