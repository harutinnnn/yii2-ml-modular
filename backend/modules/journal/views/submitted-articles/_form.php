<?php

use common\models\JournalArticles;
use common\widgets\ckeditor\CkEditor;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\modules\journal\models\JournalSectionsForm $model */
/** @var yii\widgets\ActiveForm $form */

?>

<div class="journal-sections-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(JournalArticles::statusLabels()) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'language')->textInput() ?>
                </div>
            </div>
            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, 'article_title')->textInput() ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'orcid')->textInput() ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'full_name')->textInput() ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'email')->textInput() ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">

                    <label for="">Document file</label>
                    <div>
                        <a href="<?= $model->file ?>" target="_blank"><i class="fas fa-file-alt"></i> See/Download</a>
                    </div>

                </div>
            </div>

        </div>
    </div>


    <div class="card card-outline card-primary">
        <div class="card-footer">
            <?= Html::submitButton($model === null ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>
            <?= Html::a('Cancel', ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
