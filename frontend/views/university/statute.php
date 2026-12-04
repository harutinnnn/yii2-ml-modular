<?php
use common\components\FileHelper;
use common\components\I18n;
use yii\widgets\LinkPager;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];

?>
<section class="inner-section">
    <div class="wrap inner-grid-2">
        <div>
            <?php if ($content?->getTranslation(Yii::$app->globalData->lang)->pre_title): ?>
                <div class="eyebrow red"><?= $content?->getTranslation(Yii::$app->globalData->lang)->pre_title ?></div>
            <?php endif; ?>

            <h2 class="display-inner"><?= $content?->getTranslation(Yii::$app->globalData->lang)->title ?></h2>

            <?php if ($content?->getTranslation(Yii::$app->globalData->lang)->quote): ?>
                <p class="quote-block">«<?= $content?->getTranslation(Yii::$app->globalData->lang)->quote ?>»։</p>
            <?php endif; ?>
            <div class="body-copy">
                <?= $content?->getTranslation(Yii::$app->globalData->lang)->text ?>
            </div>
        </div>
        <?php if (isset($sideMenuList) && !empty($sideMenuList)): ?>
            <aside>
                <div class="meta-label"><?= I18n::translate('quick_links') ?></div>
                <div class="link-list">
                    <?php foreach ($sideMenuList as $sideMenu): ?>

                        <a href="<?= $sideMenu['url'] ?>"><span><?= $sideMenu['title'] ?></span></a>
                    <?php endforeach; ?>
                </div>
            </aside>
        <?php endif; ?>
    </div>
</section>

<section class="inner-section white">
    <div class="wrap">
        <div class="eyebrow red">Փաստաթղթեր</div>
        <h2 class="display-inner">Հրապարակումներ</h2>
        <?php
        if (isset($statutes) && !empty($statutes)): ?>
            <?php foreach ($statutes as $statute): ?>
                <div class="doc-row">
                    <div class="doc-type"><?= strtoupper(FileHelper::fileType($statute->file)) ?></div>
                    <div>
                        <h3><?= \common\models\TranslationModel::getTranslation($statute,Yii::$app->globalData->lang) ?></h3>
                        <small><?= I18n::translate('updated') ?> <?= date('Y',$statute->updated_at) ?> · 1.2 MB</small>
                    </div>
                    <a href="<?= $statute->file ?>" target="_blank">
                        <?= I18n::translate('view_download') ?>< →
                    </a>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php
        echo LinkPager::widget([
                'pagination' => $pagination,
                'prevPageLabel' => I18n::translate('previous'),
                'nextPageLabel' => I18n::translate('next'),
                'maxButtonCount' => 5,
        ]);
        ?>

    </div>


</section>