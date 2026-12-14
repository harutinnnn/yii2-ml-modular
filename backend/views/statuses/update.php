<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Statuses $model */

$this->title = \Yii::t('app', 'Update Statuses: ') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>
<div class="statuses-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
