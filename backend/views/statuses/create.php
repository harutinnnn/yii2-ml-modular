<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Statuses $model */

$this->title = \Yii::t('app', 'Create Statuses');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Statuses'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="statuses-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
