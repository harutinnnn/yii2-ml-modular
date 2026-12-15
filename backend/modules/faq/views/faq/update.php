<?php

/** @var yii\web\View $this */
/** @var backend\modules\faq\models\FaqForm $model */

$this->title = \Yii::t('app', 'Update Faq #') . $model->faq?->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Faq'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
