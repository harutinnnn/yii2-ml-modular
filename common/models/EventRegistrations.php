<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "event_registrations".
 *
 * @property int $id
 * @property int $event_id
 * @property int $status
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property Events $event
 * @property EventRegitrationFormData[] $eventRegitrationFormDatas
 */
class EventRegistrations extends \yii\db\ActiveRecord
{


    const STATUS_SEND = 0;
    const STATUS_ACCEPTED = 1;
    const STATUS_DELETED = 2;
    const STATUS_WAITING = 3;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'event_registrations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['created_at', 'updated_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 0],
            [['event_id'], 'required'],
            [['event_id', 'status', 'created_at', 'updated_at'], 'integer'],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => Events::class, 'targetAttribute' => ['event_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'event_id' => 'Event ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Event]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvent()
    {
        return $this->hasOne(Events::class, ['id' => 'event_id']);
    }

    /**
     * Gets query for [[EventRegitrationFormDatas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEventRegitrationFormDatas()
    {
        return $this->hasMany(EventRegitrationFormData::class, ['registration_id' => 'id']);
    }

}
