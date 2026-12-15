<?php

namespace frontend\controllers;

use common\components\StatusList;
use common\helpers\I18n;
use common\models\Faq;
use common\models\PageBlockItem;
use common\models\TranslationModel;
use Yii;

/**
 * Site controller
 */
class FaqController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {


        $items = Faq::find()->where(['status' => StatusList::STATUS_PUBLISHED])->orderBy(['pos' => SORT_ASC])->all();

        return $this->render('index',
            [
                "items" => $items
            ]
        );
    }

}
