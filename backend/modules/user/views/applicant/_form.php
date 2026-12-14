<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Applicant $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="user-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">
                <?= $form->errorSummary($model) ?>
            </div>

            <div class="row">

                <div class="col-md-6">
                    <?= $form->field($model, "dob")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Date of Birth'),
                                    'type' => 'date',
                            ]) ?>
                </div>


                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(
                            \backend\modules\user\models\ApplicantForm::statusOptions()
                    ) ?>

                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'education_level')->dropDownList(
                            \common\models\EducationLevels::getFalcultiesKeyVal(),
                            ['id' => 'education_level']
                    ) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'educational_programs')->dropDownList(
                            [],
                            ['id' => 'educational_programs']
                    ) ?>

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
                            ->label(\Yii::t('app', 'First name'))
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'First name'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "last_name")
                            ->label(\Yii::t('app', 'First name'))
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'First name'),
                            ]) ?>
                </div>
            </div>

            <div class="row">


                <div class="col-md-6">
                    <?= $form->field($model, "contact_email")
                            ->textInput([
                                    'maxlength' => true,
                                    'placeholder' => \Yii::t('app', 'Email'),
                            ]) ?>
                </div>

                <div class="col-md-6">
                    <div class="row">
                        <div class="col-md-9">
                            <?= $form->field($model, "email")
                                    ->textInput([
//                                    'disabled' => intval($model->id) ? 'disabled' : false,
                                            'maxlength' => true,
                                            'placeholder' => \Yii::t('app', 'Email'),
                                            'id' => 'email'
                                    ]) ?>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">

                                <label class="control-label">&nbsp;</label>
                                <button type="button" class="btn btn-warning form-control"
                                        onclick="generateNewEmail(this,<?= $id ?>, $('#email'))"><i class="fas fa-sync"></i><?= \Yii::t('app', ' Generate') ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, "phone")
                    ->textInput(['maxlength' => true,
                    'placeholder' => \Yii::t('app', 'Phone'),]) ?>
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

    function generateNewEmail(e,id,emailObj){
        
    $.ajax({
            type: 'GET',
            url: '/admin/user/applicant/get-unique-email',
            data: {id: id},
            dataType: 'json',
            beforeSend: function (data) {
                $(e).attr('disabled',true)
            },
            success: function (data) {
                if(data.success){
                    $(emailObj).val(data.email)
                }
                $(e).attr('disabled',false)
            },
            error: function (data) {
                $(e).attr('disabled',false)
            }
        })
    
    } 

    let educational_programs = {$model->educational_programs};

    let education_level = $('#education_level');

    $('#education_level').change(function (){
        getChairsByEducationLevel($(this).val())
    })

    function getChairsByEducationLevel(education_level) {
        $.ajax({
            type: 'GET',
            url: '/admin/user/applicant/get-chairs',
            data: {education_level: education_level},
            dataType: 'json',
            beforeSend: function (data) {
                $('#education_level').attr('disabled',true)
                $('#educational_programs').html('')
            },
            success: function (data) {
            if(data){
                $('#educational_programs').html('')
        
                $.each(data,function (i,v){
        
                let selected = (i.toString() === educational_programs.toString()) ? 'selected' : ''
                $('#educational_programs').append('<option value="'+i+'" '+selected+'>'+ v+'</option>');
        
            })
            }
                $('#education_level').attr('disabled',false)
            },
            error: function (data) {
                $('#education_level').attr('disabled',false)
            }
        })
    }
    
    getChairsByEducationLevel(education_level.val())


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
