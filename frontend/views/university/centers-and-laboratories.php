<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>
<section class="inner-section white">
    <div class="wrap">
        <div class="eyebrow red">Բաժիններ</div>
        <h2 class="display-inner">Կենտրոններ և լաբորատորիաներ</h2>
        <div class="cards">
            <?php

            if (isset($centersAndLaboratories) && !empty($centersAndLaboratories)): ?>
                <?php foreach ($centersAndLaboratories as $i => $centersAndLaboratory): ?>
                    <?php
                    $url = '/' . Yii::$app->globalData->lang . '/' . trim($centersAndLaboratory->url, '/');

                    ?>
                    <article class="card">
                        <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3><?= TranslationModel::getTranslation($centersAndLaboratory, Yii::$app->globalData->lang) ?></h3>
                        <p><?= TranslationModel::getTranslation($centersAndLaboratory, Yii::$app->globalData->lang, 'text') ?></p>
                        <a href="<?= $url ?>"><?= I18n::translate('open') ?>
                            →</a>
                    </article>

                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>