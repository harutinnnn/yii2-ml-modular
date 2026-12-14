<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
?>

<div class="card card-primary">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>
        <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'key')->textInput(['maxlength' => true]) ?>
        <?= $form->field($model, 'position')->textInput(['type' => 'number']) ?>
        <div class="form-group mb-0">
            <?= Html::submitButton($model->isNewRecord ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
