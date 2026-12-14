<?php

namespace backend\modules\rooms\controllers;

use backend\modules\rooms\models\RoomsBookingSearch;
use backend\modules\rooms\models\RoomsForm;
use backend\modules\rooms\models\RoomsSearch;
use common\components\EntityTypes;
use common\components\StatusList;
use common\models\ActionLogs;
use common\models\Rooms;
use common\models\RoomsBoocking;
use common\models\TranslationModel;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class RoomsController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new RoomsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new RoomsForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Rooms',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Rooms created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $form,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new RoomsForm($this->findModel($id));

        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Rooms',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Rooms updated.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $form,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Rooms',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Rooms deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Rooms
    {
        $model = Rooms::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested rooms does not exist.');
        }

        return $model;
    }


    public function actionBooking($roomId): string
    {
        $searchModel = new RoomsBookingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, null, $roomId);

        $room = Rooms::findOne($roomId);

        return $this->render('bookings', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'room' => $room,
            'roomId' => $roomId,
        ]);
    }


    public function actionBookingUpdate(int $id, $roomId): string|Response
    {

        $model = RoomsBoocking::find()->where(['id' => $id, 'room_id' => $roomId])->one();

        $changedValues = $model->attributes;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'RoomsBoocking',
                EntityTypes::ADMIN,
                $model->id,
                $changedValues,
                $model->attributes,
            );

            Yii::$app->session->setFlash('success', 'Rooms updated.');

            return $this->redirect(['booking', 'roomId' => $roomId]);
        }

        $room = Rooms::findOne($roomId);
        return $this->render('booking-update', [
            'model' => $model,
            'room' => $room,
            'roomId' => $roomId
        ]);
    }

    public function actionReject($id, $roomId)
    {

        $model = RoomsBoocking::find()->where(['id' => $id, 'room_id' => $roomId])->one();

        $model->setAttribute('status', StatusList::STATUS_REJECTED);
        $model->update();


        $changedValues = $model->attributes;
        ActionLogs::log(
            ActionLogs::ACTION_REJECTED,
            'RoomsBoocking',
            EntityTypes::APPLICANT,
            $model->id,
            $changedValues,
            $model->attributes,
        );

        return $this->redirect(['rooms/booking', 'roomId' => $roomId]);
    }
}
