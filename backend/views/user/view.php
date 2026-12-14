<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = \Yii::t('app', 'View user #') . $model->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0"><?= $model->full_name ?></h3>
            <div>
                <?= Html::a(\Yii::t('app', 'Edit'), ['update', 'id' => $model->id], ['class' => 'btn btn-success btn-sm']) ?>
                <?= Html::a(\Yii::t('app', 'Back'), ['index'], ['class' => 'btn btn-secondary btn-sm']) ?>
            </div>
        </div>


        <?= DetailView::widget([
                'model' => $model,
                'attributes' => [
                        'id',
                        'username',
//                        'auth_key',
                        'email:email',
                        'status',
//                        'created_at',
//                        'updated_at',
//                        'verification_token',
                ],
        ]) ?>

    </div>
</div>
