<?php

/** @var yii\web\View $this */
/** @var backend\modules\news\models\AnnouncementsForm $model */

$this->title = \Yii::t('app', 'Create Announcements');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Announcements'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', [
    'model' => $model,
    'categories' => $categories ?? [],
    'tags' => $tags ?? [],
]) ?>
