<?php

use common\components\I18n;

?>
<header class="module-header">
    <a href="/<?= Yii::$app->globalData->lang ?>">
        <img src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg" alt="ՀՊՏՀ">
    </a>
    <nav>
        <a href="/<?= Yii::$app->globalData->lang ?>/events"><?= I18n::translate('events') ?></a>
        <a href="reports.html"><?= I18n::translate('reports') ?></a>
        <a href="admin-dashboard.html"><?= I18n::translate('management') ?></a>
    </nav>
    <span class="module-user">
        <a href="/<?= Yii::$app->globalData->lang ?>/logout" data-logout="">Ելք</a>
    </span>
</header>