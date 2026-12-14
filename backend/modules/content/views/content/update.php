<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\ContentForm $model */

$this->title = \Yii::t('app', 'Update Content #') . $model->content?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Content'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
