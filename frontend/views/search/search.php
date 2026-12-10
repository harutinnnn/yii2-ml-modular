<?php
/** @var frontend\models\AdvancedSearchForm $model */

use common\components\I18n;
use common\helpers\EditorJsHelper;
use common\models\TranslationModel;
use frontend\models\AdvancedSearchForm;
use yii\widgets\ActiveForm;

?>
<section class="inner-section compact" id="">
    <div class="wrap"><h2 class="display-inner"><?= I18n::translate('search_the_website') ?></h2>

        <?php $form = ActiveForm::begin([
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

        <label class="field">
            <?= I18n::translate('search_term') ?>
            <?= $form->field($model, 'searchText')->textInput(['id' => 'searchText', 'placeholder' => I18n::translate('search').'…'])->label(false) ?>
        </label>

        <label class="field">
            <?= I18n::translate('sections') ?>
            <?= $form->field($model, 'category')->dropDownList(['0' => I18n::translate('all_sections')] + AdvancedSearchForm::getCategories() ?? [], ['id' => 'category']) ?>
        </label>

        <button class="btn-red"><?= I18n::translate('search') ?></button>
        <?php ActiveForm::end(); ?>
        <p role="status">

            <?= str_replace('{total}', $total, I18n::translate('results_found_dunamic')) ?>
        </p>
        <div>

            <?php if (isset($searchData) && !empty($searchData)): ?>
                <?php foreach ($searchData as $type => $items): ?>
                    <?php if (!empty($items)): ?>
                        <?php foreach ($items as $item): ?>

                            <?php

                            list($url, $target) = AdvancedSearchForm::getSearchItemUrl($type, $item);

                            ?>
                            <article class="search-result">
                                <div class="type"><?= I18n::translate($type) ?></div>
                                <h3>
                                    <a href="<?= $url ?>" target="<?= $target ?>">

                                        <?= TranslationModel::getTranslation($item, Yii::$app->globalData->lang) ?>


                                    </a>
                                </h3>
                                <p>
                                    <?= AdvancedSearchForm::getSearchItemTextShort($type, $item) ?>
                                </p>

                                <a href="<?= $url ?>" target="<?= $target ?>"><?= I18n::translate('open') ?> →</a>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
            <?php endif; ?>


        </div>
    </div>
</section>