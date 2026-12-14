<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>
<section class="inner-section">
    <div class="wrap inner-grid-2">
        <div>
            <div class="eyebrow red"><?= I18n::translate('asue') ?></div>
            <h2 class="display-inner"><?= I18n::translate('about_the_faculty') ?></h2>
            <div class="body-copy">
                <div id="about">

                    <?php if (isset($faculty)): ?>
                        <?= TranslationModel::getTranslation($faculty, Yii::$app->globalData->lang, 'about_faculty') ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (is_file(Yii::getAlias('@frontend/web/' . $faculty->statute_file))): ?>
                <div class="eyebrow red"><?= I18n::translate('statute') ?></div>
                <a href="<?= $faculty->statute_file ?>" target="_blank">
                    <?= I18n::translate('read') ?> <span>↗</span>
                </a>
            <?php endif; ?>
        </div>

        <aside>
            <?php if (isset($sideMenuList) && !empty($sideMenuList)): ?>
                <div class="meta-label"><?= I18n::translate('quick_links') ?></div>
                <div class="link-list">
                    <?php foreach ($sideMenuList as $sideMenu): ?>

                        <a href="<?= $sideMenu['url'] ?>">
                            <span><?= $sideMenu['title'] ?></span>
                        </a>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($dekan) && !empty($dekan)): ?>
                <br>
                <div class="meta-label"><?= I18n::translate('dean') ?></div>
                <a href="/<?= Yii::$app->globalData->lang ?>/about-the-university/head-of-department/profile/<?= $faculty->dekan ?>">
                    <?= $dekan->additional->first_name . ' ' . $dekan->additional->last_name ?>
                </a>
            <?php endif; ?>

            <?php if (isset($sub_dekan) && !empty($sub_dekan)): ?>
                <br>
                <br>
                <div class="meta-label"><?= I18n::translate('deputy_dean') ?></div>
                <a href="/<?= Yii::$app->globalData->lang ?>/about-the-university/head-of-department/profile/<?= $faculty->sub_dekan ?>">
                    <?= $sub_dekan->additional->first_name . ' ' . $sub_dekan->additional->last_name ?>
                </a>
            <?php endif; ?>

        </aside>
    </div>

</section>


<section class="inner-section white">
    <div class="wrap">
        <h2 class="display-inner"><?= I18n::translate('departments') ?></h2>
        <div class="cards">
            <?php if (isset($chairs) && !empty($chairs)): ?>
                <?php foreach ($chairs as $i => $chair): ?>

                    <article class="card">
                        <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3>
                            <?= TranslationModel::getTranslation($chair, Yii::$app->globalData->lang) ?>
                        </h3>
                        <p>
                            <?= TranslationModel::getTranslation($chair, Yii::$app->globalData->lang, 'text') ?>
                        </p>
                        <?php

                        $link = '/' . Yii::$app->globalData->lang . '/about-the-university/chair/' . $chair->id;

                        ?>
                        <a href="<?= $link ?>"><?= I18n::translate('open') ?> →</a>
                    </article>

                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>
</section>