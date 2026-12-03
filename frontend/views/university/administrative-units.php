<?php
?>

<section class="inner-section white">
    <div class="wrap">
        <div class="eyebrow red"><?= I18n::translate('sections') ?></div>
        <h2 class="display-inner"><?= I18n::translate('administrative_departments') ?></h2>
        <div class="cards">
            <?php use common\components\I18n;
            use common\components\NumberHelper;
            use common\models\TranslationModel;

            if (isset($pageBlockItems) && !empty($pageBlockItems)): ?>
                <?php foreach ($pageBlockItems as $i => $pageBlockItem): ?>

                    <article class="card">
                        <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3><?= TranslationModel::getDisplayTitle($pageBlockItem, 'title') ?></h3>
                        <p> <?= TranslationModel::getDisplayTitle($pageBlockItem, 'text') ?></p>

                        <?php
                        $itemUrl = TranslationModel::getDisplayTitle($pageBlockItem, 'url');
                        ?>
                        <a href="<?= $itemUrl ?>">
                            <?= I18n::translate('open') ?> →
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
