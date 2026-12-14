<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Admissions $model */

$this->title = \Yii::t('app', 'Create Admissions');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Admissions'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="admissions-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
