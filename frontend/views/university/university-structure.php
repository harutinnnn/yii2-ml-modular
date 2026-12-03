<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>

<main>

    <section class="inner-section white">
        <div class="wrap">
            <div class="eyebrow red">Բաժիններ</div>
            <h2 class="display-inner">Կառուցվածքային միավորներ</h2>
            <div class="cards">

                <?php

                if (isset($universityStructure) && !empty($universityStructure)): ?>
                    <?php foreach ($universityStructure as $i => $university): ?>
                        <?php
                        $url = '/' . Yii::$app->globalData->lang . '/' . trim($university->url, '/');

                        ?>
                        <article class="card">
                            <div class="card-number"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                            <h3><?= TranslationModel::getTranslation($university, Yii::$app->globalData->lang) ?></h3>
                            <p><?= TranslationModel::getTranslation($university, Yii::$app->globalData->lang, 'text') ?></p>
                            <a href="<?= $url ?>"><?= I18n::translate('open') ?> →</a>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>
