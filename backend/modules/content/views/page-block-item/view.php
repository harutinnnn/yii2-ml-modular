<?php

/** @var yii\web\View $this */
/** @var common\models\PageBlockItem $model */

use yii\helpers\Html;

$this->title = \Yii::t('app', 'View Page block item #') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Page block item'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="content-view">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0"><?= Html::encode($model->getDisplayTitle()) ?></h3>
            <div>
                <?= Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm']) ?>
                <?= Html::a(\Yii::t('app', 'Back'), ['index'], ['class' => 'btn btn-secondary btn-sm']) ?>
            </div>
        </div>
        <div class="card-body">
            <p><strong><?= \Yii::t('app', 'ID:') ?></strong> <?= Html::encode($model->id) ?></p>
            <p><strong><?= \Yii::t('app', 'Status:') ?></strong> <?= Html::encode($model->getStatusLabel()) ?></p>

            <?php foreach ($model->translations as $translation): ?>
                <hr>
                <h5><?= Html::encode(strtoupper($translation->lang)) ?>: <?= Html::encode($translation->title) ?></h5>
                <div><?= $translation->text ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
