<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\UniversityStructureForm $model */

$this->title = 'Update University item #' . $model->university_structure?->id;
$this->params['breadcrumbs'][] = ['label' => 'University item', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
