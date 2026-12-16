<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "notifications".
 *
 * @property int $id
 * @property int $user_id
 * @property int $status
 * @property string $type
 * @property string $message
 * @property string|null $channel
 * @property string $created_at
 * @property string $updated_at
 *
 * @property User $user
 */
class Notifications extends \yii\db\ActiveRecord
{

    const STATUS_UNREAD = 0;
    const STATUS_READ = 1;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'notifications';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['channel'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 0],
            [['user_id', 'type', 'message'], 'required'],
            [['user_id', 'status'], 'integer'],
            [['created_at', 'updated_at'], 'safe'],
            [['type', 'message', 'channel'], 'string', 'max' => 255],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'status' => 'Status',
            'type' => 'Type',
            'message' => 'Message',
            'channel' => 'Channel',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }


    public static function getStatusLabel($status)
    {
        switch ($status) {
            case self::STATUS_UNREAD:
                return '<span class="badge">Unread</span>';
                break;
            case self::STATUS_READ:
                return '<span class="badge success">Read</span>';
                break;
            default:
                return '<span class="badge">Unread</span>';
        }
    }

}
