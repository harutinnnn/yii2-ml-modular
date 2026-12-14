<?php

/** @var yii\web\View $this */
/** @var backend\modules\rooms\models\RoomsForm $model */

$this->title = \Yii::t('app', 'Create room');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Rooms'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
