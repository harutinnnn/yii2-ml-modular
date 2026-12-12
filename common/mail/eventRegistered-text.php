<?php

/** @var yii\web\View $this */
/** @var common\models\User $user */
/** @var common\models\UserAdditionalData $additional */

use common\models\TranslationModel;


?>

    Dear <?= $model->first_name . ' ' . $model->last_name ?> You are successfully regustered
    in event <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang) ?>

    Email: <?= $model->email ?>