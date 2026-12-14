<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsTagsForm $model */

$this->title = \Yii::t('app', 'Update News Tag #') . $model->news_tags?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News tag'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
