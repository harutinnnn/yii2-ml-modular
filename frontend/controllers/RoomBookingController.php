<?php

namespace frontend\controllers;

use common\components\StatusList;
use common\helpers\I18n;
use common\models\Rooms;
use common\models\RoomsBoocking;
use common\models\TranslationModel;
use frontend\models\BookingForm;
use Yii;
use yii\helpers\ArrayHelper;
use function Adminer\where;

/**
 * Site controller
 */
class RoomBookingController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $this->layout = 'booking';

        $rooms = Rooms::find()
            ->alias('r')
            ->select([
                'r.*',
                'is_busy' => new \yii\db\Expression(
                    'CASE WHEN rb.id IS NULL THEN 0 ELSE 1 END'
                ),
            ])
            ->leftJoin(['rb' => RoomsBoocking::tableName()], [
                'and',
                'rb.room_id = r.id',
                ['rb.status' => StatusList::STATUS_PUBLISHED],
                ['rb.book_date' => date('Y-m-d')],
                ['<', 'rb.start_time', date('H:i:s')],
                ['>', 'rb.end_time', date('H:i:s')],
            ])
            ->where(['r.status' => 1])
            ->groupBy(['r.id', 'is_busy'])
            ->orderBy(['r.pos' => SORT_ASC])
            ->all();

        $roomsCount = Rooms::find()
            ->alias('r')
            ->select([
                'r.*',
                'is_busy' => new \yii\db\Expression(
                    'CASE WHEN rb.id IS NULL THEN 0 ELSE 1 END'
                ),
            ])
            ->innerJoin(['rb' => RoomsBoocking::tableName()], [
                'and',
                'rb.room_id = r.id',
                ['rb.status' => StatusList::STATUS_PUBLISHED],
                ['rb.book_date' => date('Y-m-d')],
                ['<', 'rb.start_time', date('H:i:s')],
                ['>', 'rb.end_time', date('H:i:s')],
            ])
            ->where(['r.status' => 1])
            ->groupBy(['r.id', 'is_busy'])
            ->orderBy(['r.pos' => SORT_ASC])
            ->count();

        $model = new BookingForm();


        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            $roomModel = new Rooms();

            if (!$roomModel->isBusy(
                date('Y-m-d', strtotime($model->date_start)),
                date('H:i:s'),
                $model->room_id
            )) {

                if ($model->save()) {

                    Yii::$app->session->setFlash('success_room_booking_confirmation');
                    return $this->refresh();
                }

            } else {
                $model->addError('room_id', 'This room is already booked.');
            }

        }

        return $this->render('index',
            [
                'model' => $model,
                'rooms' => $rooms,
                'roomsCount' => $roomsCount,
                'roomsList' => ArrayHelper::map($rooms, 'id', function ($model) {
                    return TranslationModel::getTranslation($model, Yii::$app->globalData->lang) . ' (' . TranslationModel::getTranslation($model, Yii::$app->globalData->lang, 'building') . ')';
                }),
            ]
        );
    }

    public function actionRoomBookTimes($roomId = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $roomModel = new Rooms();
        return $roomModel->getFreeTimeSlots($roomId, date('Y-m-d'));
    }

    public function actionGetAvailableRooms()
    {

        $post = Yii::$app->request;
        $rooms = BookingForm::findAvailable(
            $post->post('dateFilter'),
            $post->post('timeFilter'),
            $post->post('durationFilter')
        );

        return $this->renderPartial('rooms',
            [
                'rooms' => $rooms,
            ]
        );
    }

}
