<?php
$this->title = \Yii::t('app', 'Create Menu Item');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Menu'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model,'page_blocks' => $page_blocks ?? []]) ?>
