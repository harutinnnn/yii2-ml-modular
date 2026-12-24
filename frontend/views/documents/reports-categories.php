<?php

use common\components\FileHelper;
use common\components\I18n;
use yii\widgets\LinkPager;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];

?>
<section class="inner-section white">
    <div class="wrap">


        <h2 class="display-inner"><?= I18n::translate('categories') ?></h2>
        <?php
        if (isset($categories) && !empty($categories)): ?>
            <?php foreach ($categories as $category): ?>
                <div class="doc-row">
                    <a href="/<?= Yii::$app->globalData->lang ?>/about-the-university/reports/<?= \common\models\TranslationModel::getTranslation($category, Yii::$app->globalData->lang, 'slug') ?>">
                        <?= \common\models\TranslationModel::getTranslation($category, Yii::$app->globalData->lang) ?>&nbsp;&nbsp;→
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>


    </div>


</section>