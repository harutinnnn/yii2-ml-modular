<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\PageBlockForm $model */

$this->title = \Yii::t('app', 'Update Page block #') . $model->page_block?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Page block'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
