<?php

/** @var yii\web\View $this */

/** @var backend\modules\rooms\models\RoomsForm $model */

use common\components\StatusList;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

?>

<div class="statuse-form">
    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(StatusList::statusOptionsRejectShort()) ?>
                </div>

            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'book_date')->textInput(['type' => 'date','readonly' => true]) ?>
                </div>

                <div class="col-md-3">
                    <?= $form->field($model, 'start_time')->textInput(['type' => 'time','readonly' => true]) ?>
                </div>
                <div class="col-md-3">
                    <?= $form->field($model, 'end_time')->textInput(['type' => 'time','readonly' => true]) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'book_owner')->textInput(['readonly' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'purpose_of_use_or_name')->textInput(['readonly' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'equipment')->textInput(['readonly' => true]) ?>
                </div>
            </div>

        </div>
    </div>

    <div class="card card-outline card-primary">

        <div class="card-footer">
            <?= Html::submitButton($model->status === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['booking','roomId' => $roomId], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>