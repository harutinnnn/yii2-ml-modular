<?php

namespace common\models;

use common\components\StatusList;
use Yii;

/**
 * This is the model class for table "rooms_boocking".
 *
 * @property int $id
 * @property int $status
 * @property int $room_id
 * @property int $user_id
 * @property string|null $book_date
 * @property string|null $start_time
 * @property string|null $end_time
 * @property string|null $book_owner
 * @property string|null $purpose_of_use_or_name
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property string|null $equipment
 *
 * @property Rooms $room
 */
class RoomsBoocking extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rooms_boocking';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['book_date', 'start_time', 'end_time', 'book_owner', 'purpose_of_use_or_name', 'created_at', 'updated_at', 'equipment'], 'default', 'value' => null],
            [['room_id'], 'required'],
            [['room_id', 'created_at', 'updated_at','status','user_id'], 'integer'],
            [['status'], 'default', 'value' => StatusList::STATUS_PENDING],
            [['book_date', 'start_time', 'end_time'], 'safe'],
            [['book_owner', 'purpose_of_use_or_name', 'equipment'], 'string', 'max' => 255],
            [['room_id'], 'exist', 'skipOnError' => true, 'targetClass' => Rooms::class, 'targetAttribute' => ['room_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'user_id' => \Yii::t('app', 'User'),
            'room_id' => \Yii::t('app', 'Room ID'),
            'book_date' => \Yii::t('app', 'Book Date'),
            'start_time' => \Yii::t('app', 'Start Time'),
            'end_time' => \Yii::t('app', 'End Time'),
            'book_owner' => \Yii::t('app', 'Book Owner'),
            'purpose_of_use_or_name' => \Yii::t('app', 'Purpose Of Use Or Name'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'equipment' => \Yii::t('app', 'Equipment'),
            'status' => \Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Room]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoom()
    {
        return $this->hasOne(Rooms::class, ['id' => 'room_id']);
    }

}
