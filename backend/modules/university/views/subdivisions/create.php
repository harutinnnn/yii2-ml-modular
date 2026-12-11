<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\SubdivisionsForm $model */

$this->title = 'Create Subdivisions item';
$this->params['breadcrumbs'][] = ['label' => 'Subdivision items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>