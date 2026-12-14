<?php

/** @var yii\web\View $this */

/** @var backend\modules\news\models\EventsForm $model */

use common\components\FileHelper;
use common\components\StatusList;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;


?>

<div class="post-form">
    <?php $form = ActiveForm::begin(['id' => 'events-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">
                <div style="display: none;">
                    <?= $form->field($model, 'event_id')->hiddenInput()->label(false) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(StatusList::statusOptionsShort()) ?>
                </div>
            </div>


            <?= $form->field($model, 'file')->fileInput([
                    'accept' => implode(',', array_map(
                            fn($extension) => '.' . $extension,
                            array_merge(
                                    $model::IMAGE_EXTENSIONS,
                                    $model::DOCUMENT_EXTENSIONS
                            )
                    ))
            ]) ?>

            <?php if ($model->file): ?>
                <p class="mb-0">
                    <?php if (FileHelper::isFileTypeImg($model->file)): ?>
                        <img src="<?= Html::encode($model->file) ?>" alt="" style="max-height: 100px;">
                    <?php else: ?>
                        <a href="<?= $model->file ?>" target="_blank">
                            <img src="<?= FileHelper::getFileTypeIcon(FileHelper::fileType($model->file), $model->file) ?>"
                                 alt="" style="max-height: 100px;">
                        </a>
                    <?php endif; ?>
                </p>
            <?php endif; ?>


        </div>
    </div>

    <div class="card card-outline card-primary">

        <div class="card-footer">
            <?= Html::submitButton($model === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>