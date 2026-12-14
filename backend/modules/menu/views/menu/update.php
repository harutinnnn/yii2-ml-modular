<?php
$this->title = \Yii::t('app', 'Update Menu Item #') . $model->menu?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Menu'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model, 'page_blocks' => $page_blocks ?? []]) ?>
