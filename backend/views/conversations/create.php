<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Conversations $model */

$this->title = \Yii::t('app', 'Create Conversations');
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Conversations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?= $this->render('_form', [
    'model' => $model,
    'moderators' => $moderators ?? []
]) ?>