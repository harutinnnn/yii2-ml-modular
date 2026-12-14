<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Conversations $model */

$this->title = \Yii::t('app', 'Update Conversations: ') . $model->title;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Conversations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>


<?= $this->render('_form', [
    'model' => $model,
    'moderators' => $moderators ?? []
]) ?>

