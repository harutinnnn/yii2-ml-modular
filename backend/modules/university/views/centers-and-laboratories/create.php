<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\CentersAndLaboratoriesForm $model */

$this->title = \Yii::t('app', 'Create Center/Laboratory item');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Center/Laboratory items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>