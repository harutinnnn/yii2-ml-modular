<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\DocumentCategoriesForm $model */

$this->title = \Yii::t('app', 'Create Category');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Document Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
