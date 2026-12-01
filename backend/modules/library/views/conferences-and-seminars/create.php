<?php

/** @var yii\web\View $this */
/** @var backend\modules\library\models\ConferencesAndSeminarsForm $model */

$this->title = 'Create Conferences/Seminars';
$this->params['breadcrumbs'][] = ['label' => 'Conferences/Seminars', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
