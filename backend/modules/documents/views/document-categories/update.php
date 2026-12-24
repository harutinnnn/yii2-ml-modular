<?php

/** @var yii\web\View $this */
/** @var backend\modules\documents\models\DocumentCategoriesForm $model */

$this->title = \Yii::t('app', 'Update Document Category #') . $model->document_categories?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Document category'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
