<?php

/** @var yii\web\View $this */
/** @var backend\modules\posts\models\PostForm $model */

$this->title = \Yii::t('app', 'Create Post');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Posts'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
