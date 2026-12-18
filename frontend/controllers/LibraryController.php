<?php

namespace frontend\controllers;

use common\components\StatusList;
use common\helpers\I18n;
use common\models\ConferencesAndSeminars;
use common\models\ConferencesAndSeminarsMl;
use common\models\LibraryItem;
use common\models\LibraryModule;
use common\models\OnlineResources;
use common\models\OnlineServices;
use common\models\TranslationModel;
use mysql_xdevapi\CollectionModify;
use Yii;
use yii\data\ActiveDataProvider;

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

        $libraryModules = LibraryModule::find()->where(['status' => StatusList::STATUS_ACTIVE])->all();
        $onlineResources = OnlineResources::find()->where(['status' => StatusList::STATUS_ACTIVE])->orderBy(['pos' => SORT_DESC])->all();
        $onlineServices = OnlineServices::find()->where(['status' => StatusList::STATUS_ACTIVE])->orderBy(['pos' => SORT_DESC])->all();

        return $this->render('index',
            [
                'libraryModules' => $libraryModules,
                'onlineResources' => $onlineResources,
                'onlineServices' => $onlineServices,
            ]);
    }

    public function actionModule($moduleSlug = null)
    {
        $libraryModule = LibraryModule::find()->where(['slug' => $moduleSlug, 'status' => StatusList::STATUS_ACTIVE])->one();
        if (empty($libraryModule)) {
            $this->redirect('/' . Yii::$app->globalData->lang . '/digital-library');
        }

        $yearFilter = Yii::$app->request->get('year');

        if ($yearFilter > 0) {

            $libraryItems = LibraryItem::find()->where(['library_module_id' => $libraryModule->id, 'year' => $yearFilter, 'status' => StatusList::STATUS_ACTIVE])->orderBy(['year' => SORT_DESC])->all();
        } else {

            $libraryItems = LibraryItem::find()->where(['library_module_id' => $libraryModule->id, 'status' => StatusList::STATUS_ACTIVE])->orderBy(['year' => SORT_DESC])->all();
        }


        $years = LibraryItem::find()
            ->where(['library_module_id' => $libraryModule->id, 'status' => StatusList::STATUS_ACTIVE])
            ->groupBy('year')->select('year')->column();

        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($libraryModule, Yii::$app->globalData->lang, 'text'));
        Yii::$app->globalData->setPageData('headerImage', $libraryModule->img ?? '-');

        return $this->render('module',
            [
                'libraryItems' => $libraryItems,
                'years' => $years,
                'yearFilter' => $yearFilter,
            ]);
    }


    public function actionConferencesAndSeminars()
    {

        $query = ConferencesAndSeminars::find()
            ->innerJoin(ConferencesAndSeminarsMl::tableName(), ConferencesAndSeminarsMl::tableName() . '.parent_id = ' . ConferencesAndSeminars::tableName() . '.id AND ' . ConferencesAndSeminarsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"')
            ->where(['status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['date' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => ConferencesAndSeminars::PER_PAGE,
                'pageSizeParam' => false,
                'forcePageParam' => false,
            ],
        ]);


        return $this->render('conferences-and-seminars',
            [
                'conferencesAndSeminars' => $dataProvider->getModels(),
                'pagination' => $dataProvider->pagination,
            ]);

    }

    public function actionConferencesAndSeminarsView($id)
    {

        $eventItem = ConferencesAndSeminars::find()
            ->innerJoin(
                ConferencesAndSeminarsMl::tableName() . ' anMl', 'anMl.parent_id = ' . ConferencesAndSeminars::tableName() . '.id AND lang = "' . \Yii::$app->globalData->lang . '"'
            )
            ->where([ConferencesAndSeminars::tableName() . '.id' => intval($id), 'status' => StatusList::STATUS_PUBLISHED])
            ->one();


        $eventsAllLangList = ConferencesAndSeminars::find()->select([ConferencesAndSeminarsMl::tableName() . '.lang', ConferencesAndSeminarsMl::tableName() . '.title', ConferencesAndSeminarsMl::tableName() . '.id'])
            ->innerJoin(
                ConferencesAndSeminarsMl::tableName(),
                ConferencesAndSeminarsMl::tableName() . '.parent_id = ' . ConferencesAndSeminars::tableName() . '.id'
            )
            ->where([ConferencesAndSeminars::tableName() . '.id' => intval($id), 'status' => StatusList::STATUS_PUBLISHED])
            ->createCommand()
            ->queryAll();


        $navLangList = [];
        foreach ($eventsAllLangList as $eventsAllLang) {
            $navLangList[$eventsAllLang['lang']] = '/' . $eventsAllLang['lang'] . '/events/view/' . $eventsAllLang['id'];
        }
        Yii::$app->globalData->customLanguageSLugs = $navLangList;


        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('preTitle', \common\components\I18n::translate('conferences_and_seminars'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang));

        if (isset($eventItem->image)) {

            Yii::$app->globalData->setPageData('headerImage', $eventItem->image);

        } else {
            Yii::$app->globalData->setPageData('headerImage', '/images/editorial/campus-entrance.jpg');
        }


        $universityMotion = ConferencesAndSeminars::find()
            ->innerJoin(ConferencesAndSeminarsMl::tableName(), ConferencesAndSeminarsMl::tableName() . '.parent_id = ' . ConferencesAndSeminars::tableName() . '.id AND ' . ConferencesAndSeminarsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"')
            ->where(['status' => StatusList::STATUS_PUBLISHED])->andWhere(['<>', ConferencesAndSeminars::tableName() . '.id', $id])
            ->orderBy(['date' => SORT_DESC])->limit(3)->all();

        return $this->render('conferences-and-seminars-view',
            [
                'eventItem' => $eventItem,
                'navLangList' => $navLangList,
                'universityMotion' => $universityMotion
            ]
        );

    }

}
