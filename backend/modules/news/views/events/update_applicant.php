<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\EventsForm $model */

$this->title = \Yii::t('app', 'Update event applicant #') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Events'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php

/** @var yii\web\View $this */

/** @var backend\modules\news\models\EventsForm $model */

use common\components\StatusList;
use common\models\EventMemberRegistrations;
use common\models\Events;
use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

?>

<div class="post-form">
    <?php $form = ActiveForm::begin(['id' => 'events-form', 'options' => ['enctype' => 'multipart/form-data']]); ?>

    <div class="card card-primary">
        <div class="card-body">


            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'status')->dropDownList(EventMemberRegistrations::getStatsList()) ?>
                </div>
            </div>

            <?php if (isset($applicantFormData) && !empty($applicantFormData)): ?>
                <?php foreach ($applicantFormData as $applicantFormDatum): ?>
                    <div class="col-md-6">
                        <div style="display: grid;grid-template-columns: 1fr 3fr">
                            <div style="text-align: right;padding-right: 10px">
                                <strong>
                                    <?= \common\components\I18n::translate($applicantFormDatum->name) ?> :
                                </strong>
                            </div>
                            <div><?= $applicantFormDatum->value ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>

    <div class="card card-outline card-primary">

        <div class="card-footer">
            <?= Html::submitButton(\Yii::t('app', 'Update'), ['class' => 'btn btn-primary']) ?>
            <?= Html::a(\Yii::t('app', 'Cancel'), ['index'], ['class' => 'btn btn-default']) ?>
        </div>
    </div>

    <?php ActiveForm::end(); ?>
</div>
