<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\StatuteForm $model */

$this->title = 'Create Statute';
$this->params['breadcrumbs'][] = ['label' => 'Statute items', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>