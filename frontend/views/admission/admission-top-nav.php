<?php use common\components\I18n; ?>
<nav class="inner-subnav">
    <div class="wrap">
        <a href="#steps"><?= I18n::translate('how_to_apply') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>#"><?= I18n::translate('documents') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>#"><?= I18n::translate('fees') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/faq"><?= I18n::translate('asue') ?></a>
    </div>
</nav>