<?php

/** @var \yii\web\View $this */

/** @var string $content */

use common\models\TranslationModel;
use frontend\assets\AppAsset;
use yii\bootstrap5\Html;


$menuObj = $this->context->pageData['menuObj'] ?? null;
$this->title = TranslationModel::getTranslation($menuObj,Yii::$app->globalData->lang);


AppAsset::register($this);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>" class="h-100">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width,initial-scale=1" name="viewport"/>
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
        <link href="/css/homepages.css" rel="stylesheet"/>
        <link rel="stylesheet" href="/css/review-changes.css">
        <script src="/js/site-config.js" defer></script>
        <script src="/js/prototype.js" defer></script>
        <link href="/css/site.css" rel="stylesheet"/>

        <script type="text/javascript">
            const lang = '<?= Yii::$app->globalData->lang ?>'
        </script>
    </head>
    <body class="o1 <?= Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index' ? '' : 'inner-v1' ?>"
          id="top">
    <?php $this->beginBody() ?>


    <?php if (!isset($this->params['topHeader'])): ?>
        <?= $this->render('//partial/header') ?>
    <?php endif; ?>


    <?= $this->render('//partial/menu-popup') ?>
    <?= $this->render('//partial/search-popup') ?>

    <main>

        <?php if (isset($this->params['customHeader']) && !empty($this->params['customHeader'])): ?>
            <?= $this->render($this->params['customHeader']) ?>
        <?php else: ?>

            <?php if (Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index'): ?>
                <?= $this->render('//partial/home-header') ?>
            <?php elseif (empty($this->params['hideMainHeader'])): ?>
                <?= $this->render('//partial/main-header') ?>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (isset(Yii::$app->globalData->headerBottomNavbar) && Yii::$app->globalData->headerBottomNavbar): ?>
            <?= $this->render(Yii::$app->globalData->headerBottomNavbar) ?>
        <?php endif; ?>


        <?= $content ?>
    </main>
    <?= $this->render('//partial/footer') ?>

    <?php $this->endBody() ?>
    </body>
    </html>
<?php $this->endPage();
