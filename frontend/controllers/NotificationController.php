<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\Notifications;
use common\models\PageBlockItem;
use common\models\TranslationModel;
use Yii;

/**
 * Site controller
 */
class NotificationController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex($userType)
    {

        $this->layout = $userType;

//        dd(Yii::$app->user->id);

        $notifications = Notifications::find()
            ->where(['user_id' => Yii::$app->user->id])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('index',
            [
                'notifications' => $notifications
            ]
        );
    }

}
