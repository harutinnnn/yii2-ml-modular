<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\JournalAuthors $model */

$this->title = \Yii::t('app', 'Create Journal Authors');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journal Authors'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', [
        'model' => $model,
]) ?>
