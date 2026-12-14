<?php

use yii\helpers\Html;
use yii\helpers\Url;

$email = Yii::$app->user->isGuest ? Yii::t('app', 'Guest') : Yii::$app->user->identity->email;
?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= Url::to(['/site/index']) ?>" class="nav-link"><?= Yii::t('app', 'dashboard') ?></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= Yii::$app->urlManagerFrontend->createUrl(['/']) ?>" class="nav-link" target="_blank" rel="noopener"><?= Yii::t('app', 'view_site') ?></a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="false">
                <i class="far fa-user"></i>
                <span class="ml-1"><?= Html::encode($email) ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <span class="dropdown-item-text text-muted"><?= Html::encode($email) ?></span>
                <div class="dropdown-divider"></div>
                <?php if (!Yii::$app->user->isGuest): ?>
                    <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'px-3 py-1']) ?>
                    <?= Html::submitButton(\Yii::t('app', 'Logout'), ['class' => 'btn btn-link dropdown-item p-0 text-left']) ?>
                    <?= Html::endForm() ?>
                <?php endif; ?>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
    </ul>
</nav>
