<?php
use common\components\FileHelper;
use common\components\I18n;
use yii\widgets\LinkPager;

$content = $this->context->pageData['content'];
$menuObj = $this->context->pageData['menuObj'];

?>
<section class="inner-section white">
    <div class="wrap">
        <h2 class="display-inner"><?= I18n::translate('documents') ?></h2>
        <?php
        if (isset($items) && !empty($items)): ?>
            <?php foreach ($items as $item): ?>
                <div class="doc-row">
                    <div class="doc-type"><?= strtoupper(FileHelper::fileType($item->file)) ?></div>
                    <div>
                        <h3><?= \common\models\TranslationModel::getTranslation($item,Yii::$app->globalData->lang) ?></h3>
                        <small><?= I18n::translate('updated') ?> <?= date('Y',$item->updated_at) ?> · 1.2 MB</small>
                    </div>
                    <a href="<?= $item->file ?>" target="_blank">
                        <?= I18n::translate('view_download') ?> →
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