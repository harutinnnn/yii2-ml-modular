<?php

/** @var yii\web\View $this */
/** @var common\models\NewsMediaFiles $model */

$this->title = \Yii::t('app', 'Update News media file #') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'News media files'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form-media', ['model' => $model]) ?>
