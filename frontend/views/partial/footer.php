<?php

use common\components\I18n;

?>
<footer class="footer" id="contacts">
    <div class="wrap">
        <div class="footer-top">
            <div class="footer-brand">
                <img alt="ՀՊՏՀ" src="/images/logo_am.svg">
                <p>
                    <?= I18n::translate('footer_left_side_text') ?>
                </p>
            </div>

            <?php

            if (isset($this->context->pageData['footerMenuItems']) && !empty($this->context->pageData['footerMenuItems'])): ?>
                <?php foreach ($this->context->pageData['footerMenuItems'] as $footerMenuItem): ?>
                    <?php if (isset($footerMenuItem['nodes'])): ?>

                        <div>
                            <h4><?= $footerMenuItem['menu']->getTranslation(Yii::$app->globalData->lang)->title ?></h4>

                            <?php foreach ($footerMenuItem['nodes'] as $node): ?>

                                <a href="/<?= Yii::$app->globalData->lang ?>/<?= $node['menu']->url ?>">
                                    <?= $node['menu']->getTranslation(Yii::$app->globalData->lang)->title ?>
                                </a>
                            <?php endforeach; ?>
                        </div>


                    <?php endif; ?>

                <?php endforeach; ?>
            <?php endif; ?>

            <div>
                <h4>Կապ</h4>
                <a href="mailto:info@asue.am">info@asue.am</a>
                <a href="tel:+37410593416">+374 10 59 34 16</a>
                <a href="contact.html#map">Նալբանդյան 128, Երևան</a>
                <a href="#top">Վերադառնալ վերև ↑</a>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?= date('Y') ?> <?= I18n::translate('footer_rights_text') ?></span>
            <span>HY · EN · RU</span></div>
    </div>
</footer>