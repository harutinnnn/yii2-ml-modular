<?php

use common\components\I18n;
use common\components\UrlHelper;

?>
<footer class="footer" id="contacts">
    <div class="wrap">
        <div class="footer-top">
            <div class="footer-brand">
                <img alt="ՀՊՏՀ" src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg">
                <p>
                    <?= I18n::translate('footer_left_side_text') ?>
                </p>
            </div>

            <?php

            if (isset($this->context->pageData['footerMenuItems']) && !empty($this->context->pageData['footerMenuItems'])): ?>

                <?php
                $parentMenuGroupCounter = 0;
                ?>

                <?php foreach ($this->context->pageData['footerMenuItems'] as $pMenu => $footerMenuItem): ?>

                    <?php if (Yii::$app->controller->id == 'site' && Yii::$app->controller->action->id == 'index'): ?>

                        <?php if (isset($footerMenuItem['nodes'])): ?>

                            <div>
                                <h4><?= $footerMenuItem['menu']->getTranslation(Yii::$app->globalData->lang)->title ?> <?= $pMenu ?></h4>

                                <?php foreach ($footerMenuItem['nodes'] as $node): ?>

                                    <?php

                                    if (str_starts_with($node['menu']->url, '#')) {
                                        $footerSubMenuUrl = $node['menu']->url;
                                    } else {
                                        $footerSubMenuUrl = '/' . Yii::$app->globalData->lang . '/' . $node['menu']->url;
                                    }
                                    ?>

                                    <a href="<?= $footerSubMenuUrl ?>">
                                        <?= $node['menu']->getTranslation(Yii::$app->globalData->lang)->title ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>


                        <?php endif; ?>

                    <?php else: ?>

                        <?php if (isset($footerMenuItem['nodes']) && $parentMenuGroupCounter == 0): ?>

                            <div>
                                <h4><?= $footerMenuItem['menu']->getTranslation(Yii::$app->globalData->lang)->title ?> <?= $pMenu ?></h4>

                                <?php foreach ($footerMenuItem['nodes'] as $node): ?>

                                    <?php

                                    if (str_starts_with($node['menu']->url, '#')) {
                                        $footerSubMenuUrl = $node['menu']->url;
                                    } else {
                                        $footerSubMenuUrl = '/' . Yii::$app->globalData->lang . '/' . $node['menu']->url;
                                    }
                                    ?>

                                    <a href="<?= $footerSubMenuUrl ?>">
                                        <?= $node['menu']->getTranslation(Yii::$app->globalData->lang)->title ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>


                        <?php endif; ?>
                    <?php endif; ?>
                    <?php $parentMenuGroupCounter++ ?>
                <?php endforeach; ?>
            <?php endif; ?>

            <div>
                <h4><?= I18n::translate('contact') ?></h4>
                <?php if (isset(Yii::$app->globalData->settings['info_email'])): ?>
                    <a href="mailto:<?= Yii::$app->globalData->settings['info_email'] ?>"><?= Yii::$app->globalData->settings['info_email'] ?></a>
                <?php endif; ?>

                <?php if (isset(Yii::$app->globalData->settings['footer_contact_phone'])): ?>
                    <a href="tel:<?= str_replace(' ', '', Yii::$app->globalData->settings['footer_contact_phone']) ?>"><?= Yii::$app->globalData->settings['footer_contact_phone'] ?></a>
                <?php endif; ?>

                <a href="/<?= Yii::$app->globalData->lang ?>/contacy#map"><?= I18n::translate('footer_contact_address') ?></a>
                <a href="#top"><?= I18n::translate('back_to_top') ?> ↑</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> <?= I18n::translate('footer_rights_text') ?></span>
            <span class="footer-lang">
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
            </span></div>
    </div>
</footer>