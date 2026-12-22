<?php

namespace frontend\controllers;

use common\components\StatusList;
use common\helpers\I18n;
use common\models\EventMediaFiles;
use common\models\EventRegistrationDynamicModel;
use common\models\EventRegistrations;
use common\models\Events;
use common\models\EventsMl;
use common\models\News;
use common\models\NewsMl;
use common\models\TranslationModel;
use frontend\models\EventUserRegistration;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\Json;
use yii\web\Response;

/**
 * Site controller
 */
class EventController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        Yii::$app->globalData->headerBottomNavbar = '//event/header-bottom-navbar';


        $date = Yii::$app->request->get('date');


        $query = Events::find()
            ->innerJoin(EventsMl::tableName(), EventsMl::tableName() . '.events_id = ' . Events::tableName() . '.id AND ' . EventsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"')
            ->where([
                'status' => Events::STATUS_PUBLISHED,
            ])
            ->orderBy(['id' => SORT_ASC]);

        if ($date) {
            $query->andWhere(['date' => $date]);
        } else {
            $query->andWhere([
                '>=', 'date', date('Y-m-d')
            ]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Events::PER_PAGE,
                'pageSizeParam' => false,
                'forcePageParam' => false,
                'route' => 'events',
            ],
        ]);


        $latestNews = News::find()
            ->innerJoin(
                NewsMl::tableName(),
                NewsMl::tableName() . '.news_id = ' . News::tableName() . '.id'
            )
            ->where(['status' => News::STATUS_PUBLISHED])
            ->limit(3)->orderBy(['date' => SORT_DESC])->all();


        return $this->render('index',
            [
                'events' => $dataProvider->getModels(),
                'pagination' => $dataProvider->pagination,
                'latestNews' => $latestNews,
                'date' => $date
            ]
        );
    }

    public function actionView($id)
    {

        $eventItem = Events::find()
            ->innerJoin(
                EventsMl::tableName() . ' anMl', 'anMl.events_id = ' . Events::tableName() . '.id AND lang = "' . \Yii::$app->globalData->lang . '"'
            )
            ->where([Events::tableName() . '.id' => intval($id), 'status' => Events::STATUS_PUBLISHED])
            ->one();


        $eventsAllLangList = Events::find()->select([EventsMl::tableName() . '.lang', EventsMl::tableName() . '.title', Events::tableName() . '.id'])
            ->innerJoin(
                EventsMl::tableName(),
                EventsMl::tableName() . '.events_id = ' . Events::tableName() . '.id'
            )
            ->where([Events::tableName() . '.id' => intval($id), 'status' => Events::STATUS_PUBLISHED])
            ->createCommand()
            ->queryAll();

        $navLangList = [];

        foreach ($eventsAllLangList as $eventsAllLang) {
            $navLangList[$eventsAllLang['lang']] = '/' . $eventsAllLang['lang'] . '/events/view/' . $eventsAllLang['id'];
        }
        Yii::$app->globalData->customLanguageSLugs = $navLangList;


        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('preTitle', \common\components\I18n::translate('events'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($eventItem, Yii::$app->globalData->lang));

        if (isset($eventItem->image)) {

//            Yii::$app->globalData->setPageData('headerImage', $eventItem->image);

        } else {
//            Yii::$app->globalData->setPageData('headerImage', '/images/editorial/campus-entrance.jpg');
        }
        Yii::$app->globalData->setPageData('headerImage', '/images/editorial/campus-entrance.jpg');


        $universityMotion = Events::find()
            ->innerJoin(EventsMl::tableName(), EventsMl::tableName() . '.events_id = ' . Events::tableName() . '.id AND ' . EventsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"')
            ->where(['status' => Events::STATUS_PUBLISHED])->andWhere(['<>', Events::tableName() . '.id', $id])
            ->orderBy(['id' => SORT_DESC])->limit(3)->all();


        $eventMediaFiles = EventMediaFiles::find()->where(['event_id' => $id, 'status' => StatusList::STATUS_PUBLISHED])->all();


        return $this->render('view',
            [
                'eventItem' => $eventItem,
                'navLangList' => $navLangList,
                'universityMotion' => $universityMotion,
                'eventMediaFiles' => $eventMediaFiles,
            ]
        );
    }

    public function actionRegistration($eventId)
    {

        $event = Events::findOne(intval($eventId));

        $fields = Json::decode(
            $event->registration_fields ?: '[]'
        );

        $modelReg = new EventRegistrationDynamicModel($fields);
        $modelReg->scenario = EventRegistrationDynamicModel::SCENARIO_REGISTER;

        if ($event->registration_closed) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/events/view/' . $eventId);
        }
        if (empty($event)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/events');
        } else if ($event->registration_close_date < date('Y-m-d H:i:s')) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/events/view/' . $eventId);
        }

        $model = new EventUserRegistration();
        $model->event_id = intval($eventId);


        if (
            $modelReg->load(Yii::$app->request->post())
            && $modelReg->validate()
        ) {
            $formData = $modelReg->getAttributes();

            if ($model->registerMember($formData, $event)) {

                Yii::$app->session->setFlash('success_registered');
                return $this->redirect('/' . Yii::$app->globalData->lang . '/events/registration/' . $eventId . '#regitration-message');

            }
        }

        $applicantsCount = EventRegistrations::find()->where(['event_id' => $eventId])->count();

        return $this->render('registration',
            [
                'event' => $event,
                'model' => $model,
                'applicantsCount' => $applicantsCount,
                'modelReg' => $modelReg,
                'fields' => $fields,
            ]
        );
    }

    public function actionGetCalendar($year, $month)
    {

        Yii::$app->response->format = Response::FORMAT_JSON;

        $start = sprintf('%04d-%02d-01', $year, $month);
        $end = date('Y-m-d', strtotime($start . ' +1 month'));

        $rows = Events::find()
            ->select(['date'])
            ->where(['>=', 'date', $start])
            ->andWhere(['<', 'date', $end])
            ->asArray()
            ->all();


        $days = [];
        foreach ($rows as $row) {
            $day = substr($row['date'], 0, 10);
            $days[] = [
                'url' => '/' . \Yii::$app->globalData->lang . '/events?date=' . substr($row['date'], 0, 10),
                'day' => $day,
                'color' => '#7f1424',
                'textColor' => '#ffffff',
            ];
        }

        return $days;

    }


}
