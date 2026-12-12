<?php

/** @var yii\web\View $this */
/** @var backend\modules\rooms\models\RoomsForm $model */

$this->title = 'Update room #' . $model->rooms?->id;
$this->params['breadcrumbs'][] = ['label' => 'Room', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
