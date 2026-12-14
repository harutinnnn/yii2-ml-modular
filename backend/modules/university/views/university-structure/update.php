<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\UniversityStructureForm $model */

$this->title = Yii::t('app', 'update') . ' #' . $model->university_structure?->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app','university_item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
