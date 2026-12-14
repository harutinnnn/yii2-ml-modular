<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\SubdivisionsForm $model */

$this->title = \Yii::t('app', 'Update Subdivision item #') . $model->subdivisions?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Subdivision item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
