<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\SubdivisionsForm $model */

$this->title = 'Update Subdivision item #' . $model->subdivisions?->id;
$this->params['breadcrumbs'][] = ['label' => 'Subdivision item', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
