<?php

/** @var yii\web\View $this */
/** @var backend\modules\rooms\models\RoomsForm $model */

$this->title = 'Create room';
$this->params['breadcrumbs'][] = ['label' => 'Rooms', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
