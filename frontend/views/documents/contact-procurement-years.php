<?php

use common\components\FileHelper;
use common\components\I18n;
use yii\widgets\LinkPager;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];

?>
<section class="inner-section white">
    <div class="wrap">


        <h2 class="display-inner"><?= I18n::translate('years') ?></h2>
        <?php
        if (isset($years) && !empty($years)): ?>
            <?php foreach ($years as $year): ?>
                <div class="doc-row">
                    <a href="/<?= Yii::$app->globalData->lang ?>/about-the-university/contact-procurement/<?= $year ?>">
                        <?= I18n::translate('year') ?> <?= $year ?> &nbsp;&nbsp;→
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>


    </div>


</section>