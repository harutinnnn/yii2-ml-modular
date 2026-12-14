<?php

/** @var yii\web\View $this */
/** @var common\models\Setting $model */

$this->title = \Yii::t('app', 'Update Setting: ') . $model->title;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Settings'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="setting-update">
    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>
</div>
