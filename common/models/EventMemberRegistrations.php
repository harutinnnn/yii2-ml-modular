<?php

namespace common\models;

use common\behaviors\DateFormatBehavior;
use common\components\I18n;
use Yii;
use yii\helpers\ArrayHelper;

/**
 * This is the model class for table "event_member_registrations".
 *
 * @property int $id
 * @property int $event_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $phone
 * @property int $status
 *
 * @property Events $event
 */
class EventMemberRegistrations extends \yii\db\ActiveRecord
{

    const STATUS_SEND = 0;
    const STATUS_ACCEPTED = 1;
    const STATUS_DELETED = 2;
    const STATUS_WAITING = 3;

    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'dateFormat' => [
                'class' => DateFormatBehavior::class,
                'format' => 'php:d.m.Y H:i:s',
            ],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'event_member_registrations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['event_id', 'first_name', 'last_name', 'email', 'phone'], 'required'],
            [['event_id', 'status'], 'integer'],
            [['first_name', 'last_name', 'email', 'phone'], 'string', 'max' => 255],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => Events::class, 'targetAttribute' => ['event_id' => 'id']],
            ['email', 'unique',
                'targetAttribute' => ['email', 'event_id'],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'event_id' => \Yii::t('app', 'Event ID'),
            'first_name' => \Yii::t('app', 'First Name'),
            'last_name' => \Yii::t('app', 'Last Name'),
            'email' => \Yii::t('app', 'Email'),
            'phone' => \Yii::t('app', 'Phone'),
            'status' => \Yii::t('app', 'Status'),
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


    public static function getStatsList()
    {
        return [
            self::STATUS_SEND => I18n::translate('sent'),
            self::STATUS_ACCEPTED => I18n::translate('accepted'),
            self::STATUS_DELETED => I18n::translate('deleted'),
            self::STATUS_WAITING => I18n::translate('waiting'),
        ];
    }

    public static function getStatusLabel($status): string
    {
        return self::getStatsList()[$status] ?? '';
    }

}
