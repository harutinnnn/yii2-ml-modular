<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsCategoriesForm $model */

$this->title = \Yii::t('app', 'Create Category');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News Categories'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
