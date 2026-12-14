<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\modules\journal\models\JournalArticleForm $model */


$this->title = \Yii::t('app', 'Update Content #') . $model->journalArticle?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journals'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Numbers'), 'url' => ['numbers', 'id' => $journalId ?? 0, 'number_id' => $number_id ?? 0]];
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Articles'), 'url' => ['articles', 'id' => $journalId ?? 0, 'number_id' => $number_id ?? 0]];
$this->params['breadcrumbs'][] = $this->title;


?>

<?= $this->render('_article_form', [
    'model' => $model,
    'journalId' => $journalId ?? 0,
    'number_id' => $number_id ?? 0
]) ?>

