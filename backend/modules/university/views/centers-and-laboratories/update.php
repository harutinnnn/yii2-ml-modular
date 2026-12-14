<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\CentersAndLaboratoriesForm $model */

$this->title = \Yii::t('app', 'Update Center/Laboratory item #') . $model->centers_and_laboratories?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Center/Laboratory item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
