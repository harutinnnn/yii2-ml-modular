<?php

/** @var yii\web\View $this */

/** @var common\models\ArticlesAndBooksRequests $model */

use common\components\StatusList;
use backend\modules\library\widgets\NestedActiveField;
use common\models\ArticlesAndBooksRequests;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;


?>

<div class="post-form">
    <?php $form = ActiveForm::begin([
            'fieldClass' => NestedActiveField::class
    ]); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">


                <div class="col-md-6">
                    <label for="">User name</label>
                    <div>
                        <?= $model->user->additional->first_name ?? '' ?>
                        <?= $model->user->additional->last_name ?? '' ?>
                    </div>
                </div>


            </div>


            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(ArticlesAndBooksRequests::statusOptionsShort()) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'type')->dropDownList(ArticlesAndBooksRequests::optsType(), ['disabled' => true]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'base')->dropDownList(ArticlesAndBooksRequests::optsBase(), ['disabled' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'publication_year')->textInput(['readonly' => true]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'magazine_publisher')->textInput(['readonly' => true]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'publication_link')->textInput(['readonly' => true]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'doi')->textInput(['readonly' => true]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'lang')->textInput(['readonly' => true]) ?>
                </div>

            </div>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'title')->textInput(['readonly' => true]) ?>
                </div>
                <div class="col-md-12">
                    <?= $form->field($model, 'authors')->textInput(['readonly' => true]) ?>
                </div>
            </div>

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


