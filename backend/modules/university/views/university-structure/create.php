<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\UniversityStructureForm $model */

$this->title = Yii::t('app', 'create');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'University items'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>