<?php

use common\components\I18n;
use yii\widgets\ActiveForm;

?>


<div class="search-overlay" aria-hidden="true">
    <button class="search-close" data-search-close aria-label="Փակել որոնումը">×</button>
    <div class="search-inner">
        <div class="eyebrow">Գլոբալ որոնում</div>
        <?php $form = ActiveForm::begin([
                'action' => ['/' . Yii::$app->globalData->lang . '/' . 'search'],
                'method' => 'post',
                'options' => [
                        'class' => 'form-grid',
                ],
                'fieldConfig' => [
                        'template' => "{input}\n{hint}\n{error}",
                        'options' => [
                                'class' => 'field-wrapper',
                        ],
                ]
        ]); ?>

        <input type="search" name="AdvancedSearchForm[searchText]" placeholder="<?=  I18n::translate('search') ?>..."
               aria-label="Որոնում">

        <button type="submit"><?= I18n::translate('search') ?> →</button>
        <?php ActiveForm::end(); ?>
        <p><?= I18n::translate('search_popoup_bottom_text') ?></p>
    </div>
    <a class="search-advanced"
       href="/<?= Yii::$app->globalData->lang ?>/search"><?= I18n::translate('advanced_search') ?> →</a>
</div>