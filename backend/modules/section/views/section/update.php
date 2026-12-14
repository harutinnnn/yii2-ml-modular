<?php
$this->title = \Yii::t('app', 'Update Section: ') . $model->title;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Sections'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', ['model' => $model]) ?>
