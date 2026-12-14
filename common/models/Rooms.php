<?php

namespace common\models;

use common\components\StatusList;
use Yii;

/**
 * This is the model class for table "rooms".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property int $capacity
 * @property string|null $img
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property RoomsBoocking[] $roomsBoockings
 * @property RoomsMl[] $roomsMls
 */
class Rooms extends \yii\db\ActiveRecord
{

    public $is_busy;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rooms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['img', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['pos'], 'default', 'value' => 0],
            [['capacity'], 'required'],
            [['status', 'pos', 'capacity', 'created_at', 'updated_at'], 'integer'],
            [['img'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Pos'),
            'capacity' => \Yii::t('app', 'Capacity'),
            'img' => \Yii::t('app', 'Img'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),

            'is_busy' => \Yii::t('app', 'Occupied'),
        ];
    }

    /**
     * Gets query for [[RoomsBoockings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoomsBoockings()
    {
        return $this->hasMany(RoomsBoocking::class, ['room_id' => 'id']);
    }

    /**
     * Gets query for [[RoomsMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(RoomsMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }


    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {
            $this->created_at = time();
            $this->updated_at = time();
        } else {
            $this->updated_at = time();
        }

        return true;
    }

    /*
     | $rooms = Rooms::findWithAvailability(
     | '2026-12-17',
     | '17:30:00',
     | '18:30:00'
     | )->all();
     */
    public static function findWithAvailability($date, $startTime, $endTime)
    {
        return static::find()
            ->alias('r')
            ->select([
                'r.*',
                'is_busy' => new \yii\db\Expression(
                    'CASE WHEN EXISTS (
                    SELECT 1
                    FROM rooms_boocking rb
                    WHERE rb.room_id = r.id
                    AND rb.book_date = :book_date
                    AND rb.start_time < :end_time
                    AND rb.end_time > :start_time
                ) THEN 1 ELSE 0 END',
                    [
                        ':book_date' => $date,
                        ':start_time' => $startTime,
                        ':end_time' => $endTime,
                    ]
                ),
            ])
            ->where(['r.status' => 1])
            ->orderBy(['r.pos' => SORT_ASC]);
    }

    public function isBusy($date, $time, $roomId)
    {
        $rooms = RoomsBoocking::find()->where([
            'and',
            ['room_id' => $roomId],
            ['book_date' => $date],
            ['<', 'start_time', $time],
            ['>', 'end_time', $time],
            ['status' => StatusList::STATUS_PUBLISHED],
        ])->count();
        return $rooms > 0;
    }

    public function getFreeTimeSlots(
        $roomId,
        $date = null,
        $dayStart = '09:00:00',
        $dayEnd = '24:00:00'
    ) {
        $date = $date ?? date('Y-m-d');

        $bookings = RoomsBoocking::find()
            ->where([
                'room_id' => $roomId,
                'book_date' => $date,
            ])
            ->select(['start_time', 'end_time'])
            ->asArray()
            ->all();


        $start = strtotime($date . ' ' . $dayStart);
        $end = strtotime($date . ' ' . $dayEnd);

        $slots = [];

        for ($time = $start; $time + 3600 <= $end; $time += 3600) {

            $slotStart = $time;
            $slotEnd = $time + 3600;

            $isBusy = false;

            foreach ($bookings as $booking) {
                $bookingStart = strtotime($date . ' ' . $booking['start_time']);
                $bookingEnd = strtotime($date . ' ' . $booking['end_time']);

                // Ignore invalid bookings
                if ($bookingEnd <= $bookingStart) {
                    continue;
                }

                if ($slotStart < $bookingEnd && $slotEnd > $bookingStart) {
                    $isBusy = true;
                    break;
                }
            }

            $slots[] = [
                'start_time' => date('H:i', $slotStart),
                'end_time' => date('H:i', $slotEnd),
                'busy' => $isBusy,
            ];
        }

        return $slots;
    }
}
