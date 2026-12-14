<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Applicant $model */

$this->title = \Yii::t('app', 'Create Staff');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Staff'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<?= $this->render('_form', [
        'model' => $model,
]) ?>

