<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var backend\modules\user\models\TeacherForm $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">
                <?= $form->errorSummary($model) ?>
            </div>



            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'is_teacher')->checkbox() ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/png,image/jpeg,image/gif,image/webp']) ?>
                    <?php if ($model->image): ?>
                        <?= Html::img($model->image, ['alt' => '', 'style' => 'max-height: 100px;', 'class' => 'img-thumbnail']) ?>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (!$model): ?>

                <div class="row">
                    <div class="col-md-6">
                        <?= $form->field($model, 'status')->dropDownList(
                                \common\models\Student::statusOptions()
                        ) ?>

                    </div>
                </div>
            <?php endif; ?>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, "teacher_academic_degree")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Teacher degree'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "teacher_position")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Position'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "profession")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Profession'),
                            ]) ?>
                </div>

            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'faculty')->dropDownList(
                            \common\models\Faculties::getFalcultiesKeyVal(),
                            ['id' => 'faculty']
                    ) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'chair')->dropDownList(
                            [],
                            ['id' => 'chair']
                    ) ?>

                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, "first_name")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'First name'),
                            ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, "last_name")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Last name'),
                            ]) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, "middle_name")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Middle name'),
                            ]) ?>
                </div>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, "contact_email")
                            ->textInput([
                                    'disabled' => intval($model->id) ? 'disabled' : false,
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Email'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "email")
                            ->textInput([
                                    'disabled' => intval($model->id) ? 'disabled' : false,
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Email'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "phone")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Phone'),
                            ]) ?>
                </div>
            </div>

        </div>
    </div>


    <div class="form-group">
        <?= Html::submitButton(\Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php $this->registerJsFile('/admin/js/scripts.js'); ?>

<?php

$this->registerJs(<<<JS

    let chair = {$model->chair};
    
    let faculty = $('#faculty');
    
    $('#faculty').change(function (){
        getChairsByFaculty($(this).val())    
    })
    
    function getChairsByFaculty(faculty) {
        $.ajax({
            type: 'GET',
            url: '/admin/user/teacher/get-chairs',
            data: {faculty_id: faculty},
            dataType: 'json',
            beforeSend: function (data) {
                $('#faculty').attr('disabled',true)
                $('#chair').html('')
            },
            success: function (data) {
                if(data){
                    $('#chair').html('')
                    
                    $.each(data,function (i,v){
                    
                        let selected = (i.toString() === chair.toString()) ? 'selected' : '' 
                        $('#chair').append('<option value="'+i+'" '+selected+'>'+ v+'</option>');
                        
                    })
                }
                $('#faculty').attr('disabled',false)
            },
            error: function (data) {
                $('#faculty').attr('disabled',false)
            }
        })    
    }
    getChairsByFaculty(faculty.val())
    
    
JS, \yii\web\View::POS_END);
?>
