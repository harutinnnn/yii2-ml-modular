<?php

/** @var yii\web\View $this */
/** @var common\models\Student $model */

$this->title = \Yii::t('app', 'Update Teacher: ') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Students'), 'url' => ['index']];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>

<?= $this->render('_form', [
        'model' => $model,
]) ?>
