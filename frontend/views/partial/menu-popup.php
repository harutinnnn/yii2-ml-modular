<?php

use common\components\I18n;
use common\components\UrlHelper;
use yii\helpers\Html;

$parentCounter = 0;
$childCounter = 0;

$menuObj = $this->context->pageData['menuObj'] ?? null;
$menuObjUrl = $menuObj->url ?? '';

$parentMenuObj = $this->context->pageData['parentMenuObj'] ?? null;
$parentMenuObjUrl = $parentMenuObj->url ?? '';

$preParentMenuObj = $this->context->pageData['preParentMenuObj'] ?? null;
$preParentMenuObjUrl = $preParentMenuObj->url ?? '';

$mainMenuItems = $this->context->pageData['mainMenuItems'];

?>
<div aria-hidden="true" class="menu-panel">
    <button aria-label="Փակել մենյուն" class="menu-close" data-menu-close="">×</button>
    <a class="menu-logo" href="/<?= Yii::$app->globalData->lang ?>"><img alt="ՀՊՏՀ" src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg"></a>
    <div class="two-step-menu">
        <div class="two-step-main">
            <div class="two-step-kicker">Բաժիններ</div>
            <?php if (isset($this->context->pageData['mainMenuItems']) && !empty($this->context->pageData['mainMenuItems'])): ?>
                <?php foreach ($this->context->pageData['mainMenuItems'] as $mainMenuItem): ?>
                    <?php ?>
                    <!--                    <button class="menu-main-item --><?php //= $parentCounter == 0 || $preParentMenuObjUrl == $mainMenuItem['menu']->url ? 'active' : '' ?><!--"-->
                    <button class="menu-main-item <?= $preParentMenuObjUrl == $mainMenuItem['menu']->url || $parentMenuObjUrl == $mainMenuItem['menu']->url ? 'active' : '' ?>"
                            data-menu-index="<?= $mainMenuItem['menu']->id ?>"
                            type="button">
                        <span><?= $mainMenuItem['menu']->getTranslation(Yii::$app->globalData->lang)->title ?></span><b>→</b>
                    </button>
                    <?php $parentCounter++; ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <?php if (Yii::$app->user->isGuest): ?>
                <a href="/<?= Yii::$app->globalData->lang ?>/login">
                    <button class="menu-main-item"
                            type="button">
                        <span><?= I18n::translate('login') ?></span><b>→</b>
                    </button>
                </a>
            <?php else: ?>

                <?= Html::beginForm(['/' . Yii::$app->globalData->lang . '/logout'], 'post', ['id' => 'logoutForm']) ?>


                <a href="javascript:void(0)" onclick="$('#logoutForm').submit()">
                    <button class="menu-main-item"
                            type="button">
                        <?= \common\components\I18n::translate('sign_out') ?>
                    </button>
                </a>

                <?= Html::endForm() ?>


            <?php endif; ?>


        </div>


        <div class="two-step-sub">
            <div class="mobile-submenu-header">
                <button type="button" class="mobile-menu-back"><span aria-hidden="true">←</span> Բաժիններ</button>
                <h2 class="mobile-submenu-title"></h2>
            </div>

            <?php if (isset($this->context->pageData['mainMenuItems']) && !empty($this->context->pageData['mainMenuItems'])): ?>
                <?php foreach ($this->context->pageData['mainMenuItems'] as $mainMenuItem): ?>
                    <?php if (isset($mainMenuItem['nodes'])): ?>



                        <?php if (isset($mainMenuItem['is_flat_menu']) && $mainMenuItem['is_flat_menu']): ?>


                            <div class="two-step-panel flat-menu <?= $childCounter == 0 ? 'active' : '' ?>"
                                 data-menu-panel="<?= $mainMenuItem['menu']->id ?>">
                                <div class="submenu-col">
                                    <?php foreach ($mainMenuItem['nodes'] as $node): ?>

                                        <a href="/<?= Yii::$app->globalData->lang ?>/<?= $node['menu']->url ?>"
                                           class="<?= $node['menu']->url == $menuObjUrl ? 'active' : '' ?>">
                                            <?= $node['menu']->getTranslation(Yii::$app->globalData->lang)->title ?>
                                        </a>


                                    <?php endforeach; ?>
                                </div>
                            </div>

                        <?php else: ?>
                            <div class="two-step-panel <?= $childCounter == 0 ? 'active' : '' ?>"
                                 data-menu-panel="<?= $mainMenuItem['menu']->id ?>">
                                <?php foreach ($mainMenuItem['nodes'] as $node): ?>

                                    <div class="submenu-col">
                                        <h4><?= $node['menu']->getTranslation(Yii::$app->globalData->lang)->title ?></h4>
                                        <?php if (isset($node['nodes'])): ?>
                                            <?php foreach ($node['nodes'] as $subNode): ?>
                                                <a href="/<?= Yii::$app->globalData->lang ?>/<?= $mainMenuItem['menu']->url ?>/<?= $subNode['menu']->url ?>" class="<?= $subNode['menu']->url == $menuObjUrl ? 'active' : '' ?>">
                                                    <?= $subNode['menu']->getTranslation(Yii::$app->globalData->lang)->title ?>
                                                </a>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </div>

                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    <?php endif; ?>
                    <?php $childCounter++; ?>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>
    </div>
    <div class="menu-bottom">
        <span>Հայաստանի պետական տնտեսագիտական համալսարան</span>
        <span>Նալբանդյան 128, Երևան</span>
        <span>
                             <?php

                             $currentUrl = Yii::$app->request->url;


                             $langList = [];
                             foreach (Yii::$app->globalData->languages as $langCode => $langTitle) {

                                 if (isset(Yii::$app->globalData->customLanguageSLugs[$langCode])) {


                                     if ($langCode == Yii::$app->globalData->lang) {
                                         $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<span class="active">' . strtoupper($langCode) . '</span>';
                                     } else {
                                         $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<a href="' . Yii::$app->globalData->customLanguageSLugs[$langCode] . '">' . strtoupper($langCode) . '</a>';
                                     }

                                 } else {

                                     $newUrl = UrlHelper::findAndChangeUrlLang($currentUrl, $langCode);

                                     $isActive = '';
                                     if ($langCode == Yii::$app->globalData->lang) {
                                         $langList[$langCode] = '<span class="active">' . strtoupper($langCode) . '</span>';
                                     } else {
                                         $langList[$langCode] = '<a href="' . $newUrl . '">' . strtoupper($langCode) . '</a>';
                                     }
                                 }
                             }
                             ?>
                             <?= implode(' · ', $langList) ?>
        </span>
    </div>
</div>