<?php

/** @var yii\web\View $this */
/** @var backend\modules\library\models\LibraryItemForm $model */

$this->title = \Yii::t('app', 'Create Library item');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Library items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model,'libraryModules' => $libraryModules ?? []]) ?>