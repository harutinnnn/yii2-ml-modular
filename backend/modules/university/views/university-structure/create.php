<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\UniversityStructureForm $model */

$this->title = 'Create University item';
$this->params['breadcrumbs'][] = ['label' => 'University items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>