<?php

use common\models\TranslationModel;
use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\EventUserRegistration $model */
/** @var common\models\UserAdditionalData $additional */

?>
<div class="verify-email">
    <h2>
        Dear <?= $model->first_name . ' ' . $model->last_name ?> You are successfully regustered
        in event <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang) ?>
    </h2>
    <p>Email: <?= Html::encode($model->email) ?>,</p>
</div>
