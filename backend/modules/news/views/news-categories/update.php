<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsCategoriesForm $model */

$this->title = \Yii::t('app', 'Update News Category #') . $model->news_categories?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News category'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
