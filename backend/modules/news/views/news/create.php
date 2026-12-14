<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\NewsForm $model */

$this->title = \Yii::t('app', 'Create News');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', [
    'model' => $model,
    'categories' => $categories ?? [],
    'tags' => $tags ?? [],
]) ?>
