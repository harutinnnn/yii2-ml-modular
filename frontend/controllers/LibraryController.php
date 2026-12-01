<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\LibraryItem;
use common\models\LibraryModule;
use common\models\OnlineResources;
use common\models\TranslationModel;
use mysql_xdevapi\CollectionModify;
use Yii;

/**
 * Site controller
 */
class LibraryController extends MyController
{


    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $this->layout = 'library';


        $libraryModules = LibraryModule::find()->all();

        $onlineResources = OnlineResources::find()->orderBy(['pos' => SORT_DESC])->all();


        return $this->render('index',
            [
                'libraryModules' => $libraryModules,
                'onlineResources' => $onlineResources,
            ]);
    }

    public function actionModule($moduleSlug = null)
    {
        $libraryModule = LibraryModule::find()->where(['slug' => $moduleSlug])->one();
        if (empty($libraryModule)) {
            $this->redirect('/' . Yii::$app->globalData->lang . '/digital-library');
        }

        $yearFilter = Yii::$app->request->get('year');

        if ($yearFilter) {

            $libraryItems = LibraryItem::find()->where(['library_module_id' => $libraryModule->id, 'year' => $yearFilter])->orderBy(['year' => SORT_DESC])->all();
        } else {

            $libraryItems = LibraryItem::find()->where(['library_module_id' => $libraryModule->id])->orderBy(['year' => SORT_DESC])->all();
        }


        $years = LibraryItem::find()
            ->where(['library_module_id' => $libraryModule->id])
            ->groupBy('year')->select('year')->column();

        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang));
//        Yii::$app->globalData->setPageData('preTitle', \common\components\I18n::translate('structure'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang, 'text'));
//        Yii::$app->globalData->setPageData('afterTitle', TranslationModel::getTranslation($menuObj, Yii::$app->globalData->lang, 'description'));
        Yii::$app->globalData->setPageData('headerImage', $libraryModule->img ?? '-');

        return $this->render('module',
            [
                'libraryItems' => $libraryItems,
                'years' => $years,
                'yearFilter' => $yearFilter,
            ]);
    }

}
