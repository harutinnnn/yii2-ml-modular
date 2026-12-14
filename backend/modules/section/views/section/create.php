<?php
$this->title = \Yii::t('app', 'Create Section');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Sections'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
