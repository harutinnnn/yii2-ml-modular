<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\PageBlockItem;
use common\models\TranslationModel;
use Yii;

/**
 * Site controller
 */
class ContentController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex($slug1, $slug2 = null)
    {

        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }


        $view = 'index';
        if(
            !TranslationModel::getTranslation($this->pageData['content'],Yii::$app->globalData->lang)  ||
            TranslationModel::getTranslation($this->pageData['content'],Yii::$app->globalData->lang) && !strlen(trim(TranslationModel::getTranslation($this->pageData['content'],Yii::$app->globalData->lang)))
        ){
            $view = 'no-content-with-current-language';
        }


        return $this->render($view,
            [
                'sideMenuList' => $this->pageData['sideMenuList'],
                'pageBlock' => $pageBlock,
                'pageBlockItems' => $pageBlockItems,
            ]
        );
    }

}
