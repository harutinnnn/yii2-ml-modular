<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsTagsForm $model */

$this->title = \Yii::t('app', 'Create Tag');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News Tags'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
