<?php

/** @var yii\web\View $this */
/** @var backend\modules\content\models\PageBlockItemForm $model */

$this->title = \Yii::t('app', 'Update Page block item #') . $model->page_block_item?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Page block item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
