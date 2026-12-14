<?php

/** @var yii\web\View $this */

/** @var backend\modules\education\models\ScheduleForm $model */


use backend\modules\library\widgets\NestedActiveField;
use common\models\TranslationModel;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$languages = $model->getLanguages();
$editorConfigs = [];
$csrfParam = Yii::$app->request->csrfParam;
$csrfToken = Yii::$app->request->csrfToken;
?>

<div class="post-form">
    <?php $form = ActiveForm::begin([
            'fieldClass' => NestedActiveField::class,
            'options' => ['enctype' => 'multipart/form-data'],
    ]); ?>

    <div class="card card-primary">
        <div class="card-body">

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(\common\components\StatusList::statusOptionsShort()) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'course')->textInput() ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'year')->textInput() ?>
                </div>


            </div>

            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'faculty_id')->dropDownList(
                            $faculties ?? [],
                            ['id' => 'faculty']
                    ) ?>
                </div>

                <div class="col-md-6">
                    <?= $form->field($model, 'chair_id')->dropDownList(
                            [],
                            ['id' => 'chair']
                    ) ?>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <?= $form->field($model, 'scheduleFile')->fileInput() ?>
                    <?php if (strlen(trim($model->file))): ?>
                        <p class="mb-0">
                            <a href="<?= $model->file ?>" target="_blank"><?= \Yii::t('app', 'View file') ?>
                                <?= TranslationModel::getTranslation($model, 'en') ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <div class="card card-outline card-primary">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs" role="tablist">
                <?php foreach ($languages as $index => $language): ?>
                    <li class="nav-item">
                        <a
                                class="nav-link <?= $index === 0 ? 'active' : '' ?>"
                                id="lang-tab-<?= Html::encode($language->code) ?>"
                                data-toggle="pill"
                                href="#lang-pane-<?= Html::encode($language->code) ?>"
                                role="tab"
                                aria-controls="lang-pane-<?= Html::encode($language->code) ?>"
                                aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"
                        >
                            <?= Html::encode(strtoupper($language->code)) ?>: <?= Html::encode($language->name) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <?php foreach ($languages as $index => $language): ?>
                    <div
                            class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>"
                            id="lang-pane-<?= Html::encode($language->code) ?>"
                            role="tabpanel"
                            aria-labelledby="lang-tab-<?= Html::encode($language->code) ?>"
                    >
                        <?= $form->field($model, "translations[{$language->code}][title]")
                                ->label(\Yii::t('app', 'Title ({value1})', ['value1' => $language->name]))
                                ->textInput([
                                        'maxlength' => true,
                                        'placeholder' => \Yii::t('app', 'Title in {value1}', ['value1' => $language->name]),
                                ]) ?>


                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="card-footer">
            <?= Html::submitButton($model->schedule === null ? \Yii::t('app', 'Create') : \Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php

$this->registerJs(<<<JS

    let chair = {$model->chair_id};
    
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

