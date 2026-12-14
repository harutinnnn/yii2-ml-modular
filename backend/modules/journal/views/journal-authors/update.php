<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\JournalAuthors $model */

$this->title = \Yii::t('app', 'Update Journal Authors: ') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journal Authors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>

<?= $this->render('_form', [
        'model' => $model,
]) ?>