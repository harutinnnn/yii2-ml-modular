<?php

use common\components\FileHelper;
use common\components\I18n;
use common\models\TranslationModel;
use yii\widgets\LinkPager;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];

?>
<section class="inner-section white">
    <div class="wrap">
        <h2 class="display-inner">
            <?php if (isset($parent) && $parent): ?>
                <?= TranslationModel::getTranslation($parent, Yii::$app->globalData->lang) ?> ·
            <?php else: ?>
                <?= I18n::translate('documents') ?>
            <?php endif; ?>
        </h2>
        <?php
        if (isset($items) && !empty($items)): ?>
            <?php foreach ($items as $item): ?>

                <?php if ($item['hasNodes']): ?>

                    <div class="doc-row">
                        <div class="doc-type"></div>
                        <a href="">
                            <h3>
                                <?= TranslationModel::getTranslation($item['item'], Yii::$app->globalData->lang) ?>
                            </h3>
                        </a>
                        <a href="/<?= Yii::$app->globalData->lang ?>/about-the-university/reports/<?= $item['item']->id ?>">
                            <?= I18n::translate('view') ?> →
                        </a>
                    </div>

                <?php else: ?>

                    <div class="doc-row">
                        <div class="doc-type"><?= strtoupper(FileHelper::fileType($item['item']->file)) ?></div>
                        <div>
                            <?php

                            $fileSize = 0;
                            if (is_file(Yii::getAlias('@frontend/web' . $item['item']->file))) {

                                $fileSize = filesize(Yii::getAlias('@frontend/web' . $item['item']->file));
                            }

                            ?>
                            <h3><?= \common\models\TranslationModel::getTranslation($item['item'], Yii::$app->globalData->lang) ?></h3>
                            <small><?= I18n::translate('updated') ?> <?= date('Y', $item['item']->updated_at) ?> ·
                                <?= FileHelper::getFileSizeMb($fileSize) ?>MB</small>
                        </div>
                        <a href="<?= $item['item']->file ?>" target="_blank">
                            <?= I18n::translate('view_download') ?> →
                        </a>
                    </div>
                <?php endif; ?>

            <?php endforeach; ?>
        <?php endif; ?>

    </div>


</section>