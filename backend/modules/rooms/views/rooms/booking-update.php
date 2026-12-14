<?php

/** @var yii\web\View $this */

/** @var backend\modules\rooms\models\RoomsForm $model */

use common\models\TranslationModel;

$roomName = TranslationModel::getTranslation($room, 'en') . ' -  ' . TranslationModel::getTranslation($room, 'en', 'building');

$this->title = \Yii::t('app', 'Update booking  #') . $model->id . \Yii::t('app', ' Room(') . $roomName . ') ';
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Room booking'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_booking-form', ['model' => $model,'roomId' => $roomId]) ?>
