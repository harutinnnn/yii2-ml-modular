<?php

/** @var yii\web\View $this */
/** @var backend\modules\library\models\LibraryModuleForm $model */

$this->title = \Yii::t('app', 'Create Library Module');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Library Modules'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'menuItem' => $menuItem ?? []]) ?>