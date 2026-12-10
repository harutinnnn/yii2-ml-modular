<?php


use common\components\I18n;
use common\models\TranslationModel; ?>

<?= $this->render("admission-top-nav"); ?>


<section class="inner-section" id="steps">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('step_by_step') ?></div>
        <h2 class="display-inner"><?= I18n::translate('how_to_apply') ?></h2>
        <div class="inner-grid-4">
            <?php if (isset($pageBlockItems) && !empty($pageBlockItems)): ?>
                <?php foreach ($pageBlockItems as $i => $pageBlockItem): ?>
                    <div style="background:#fff;padding:30px">
                        <div class="meta-label"><?= I18n::translate('step') ?> <?= $i + 1 ?></div>
                        <h3 style="font-family:Georgia,serif;font-size:25px">
                            <?= TranslationModel::getTranslation($pageBlockItem,Yii::$app->globalData->lang) ?>
                        </h3>
                        <p class="body-copy" style="font-size:14px">
                            <?= TranslationModel::getTranslation($pageBlockItem,Yii::$app->globalData->lang,'text') ?>
                        </p>
                    </div>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>