<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\SubdivisionsForm $model */

$this->title = \Yii::t('app', 'Create Subdivisions item');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Subdivision items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>