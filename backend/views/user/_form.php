<?php

use backend\models\User;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?>

    <div class="user-form">

        <?php $form = ActiveForm::begin(); ?>

        <div class="card card-primary">
            <div class="card-body">
                <?= $form->field($model, 'status')->dropDownList(
                        $model->id ?
                                User::statusOptions() :
                                [User::STATUS_INACTIVE => Yii::t('app', 'Pending')]
                ) ?>


                <?= $form->field($model, "full_name")
                        ->label(\Yii::t('app', 'Full name'))
                        ->textInput([
                                'maxlength' => true,
                                'placeholder' => \Yii::t('app', 'Full name'),
                        ]) ?>

                <?= $form->field($model, "username")
                        ->label(\Yii::t('app', 'Username'))
                        ->textInput([
                                'maxlength' => true,
                                'placeholder' => \Yii::t('app', 'Username'),
                        ]) ?>

                <?= $form->field($model, "email")
                        ->label(\Yii::t('app', 'Email'))
                        ->textInput([
                                'maxlength' => true,
                                'placeholder' => \Yii::t('app', 'Email'),
                        ]) ?>



                <?= $form->field($model, "password")
                        ->label(\Yii::t('app', 'Password'))
                        ->textInput([
                                'maxlength' => true,
                                'placeholder' => \Yii::t('app', 'Password'),
                                'id' => 'user-password'
                        ]) ?>
                <?=
                Html::button(\Yii::t('app', 'Generate Password'), ['onclick' => 'generatePassword(8)'])

                ?>


            </div>
        </div>


        <div class="form-group">
            <?= Html::submitButton(\Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>

<?php $this->registerJsFile('/admin/js/scripts.js'); ?>
