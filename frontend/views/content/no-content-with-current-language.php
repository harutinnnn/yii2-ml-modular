<?php

use common\components\I18n;
use common\models\Language;
use common\models\TranslationModel;
use yii\helpers\ArrayHelper;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];
$languages = ArrayHelper::map(Language::find()->all(), 'code', 'name');
?>


<section class="inner-section">
    <div class="wrap inner-grid-2">
        <div>

            <h2 class="display-inner"><?= I18n::translate('no_content_with_current_language') ?></h2>

            <div class="body-copy">
                <?= I18n::translate('no_content_with_current_language_text') ?>
                <p>
                    <?= I18n::translate('for_example') ?>`

                    <?php foreach ($languages as $langCode => $landTitle): ?>
                        <?php if ($langCode !== Yii::$app->globalData->lang): ?>
                            <?php
                            $url = trim(Yii::$app->request->url, '/');
                            $url = explode('/', $url);
                            $url[0] = $langCode;
                            ?>
                            <a href="/<?= implode('/', $url) ?>" class="no-content-lang-url"><?= $landTitle ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>

                </p>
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



<?php if (isset($pageBlock) && !empty($pageBlock) && isset($pageBlockItems) && !empty($pageBlockItems)): ?>


    <?php if ($pageBlock->type == \common\models\PageBlock::TYPE_CART): ?>

        <section class="inner-section white">
            <div class="wrap">
                <div class="eyebrow red"><?= TranslationModel::getDisplayTitle($pageBlock, 'pre_title') ?></div>
                <h2 class="display-inner"><?= TranslationModel::getDisplayTitle($pageBlock) ?></h2>
                <div class="cards">
                    <?php foreach ($pageBlockItems as $i => $pageBlockItem): ?>
                        <?php

                        $index = $i + 1;
                        if (strlen($index) < 2) {
                            $index = '0' . $index;
                        }
                        ?>
                        <article class="card">

                            <div class="card-number"><?= $index ?></div>
                            <h3><?= TranslationModel::getDisplayTitle($pageBlockItem, 'title') ?></h3>
                            <p>
                                <?= TranslationModel::getDisplayTitle($pageBlockItem, 'text') ?>
                            </p>


                            <?php
                            $itemUrl = TranslationModel::getDisplayTitle($pageBlockItem, 'url');
                            ?>
                            <?php if ($itemUrl && strlen(trim($itemUrl))): ?>
                                <a href="<?= $itemUrl ?>"><?= I18n::translate('open') ?> →</a>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php else: ?>
        <section class="inner-section white">
            <div class="wrap">
                <div class="eyebrow red"><?= TranslationModel::getDisplayTitle($pageBlock, 'pre_title') ?></div>
                <h2 class="display-inner"><?= TranslationModel::getDisplayTitle($pageBlock) ?></h2>
                <div class="facts-list">
                    <?php foreach ($pageBlockItems as $i => $pageBlockItem): ?>
                        <div>
                            <strong><?= TranslationModel::getDisplayTitle($pageBlockItem, 'title') ?></strong>
                            <span>
                            <?= TranslationModel::getDisplayTitle($pageBlockItem, 'text') ?>
                        </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>
<?php endif; ?>