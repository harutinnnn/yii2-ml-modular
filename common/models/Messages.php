<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "messages".
 *
 * @property int $id
 * @property int $conversation_id
 * @property int $sender_id
 * @property string $message
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $type
 *
 * @property Conversations $conversation
 * @property MessageReads[] $messageReads
 */
class Messages extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'messages';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['updated_at','type'], 'default', 'value' => null],
            [['conversation_id', 'sender_id', 'message'], 'required'],
            [['conversation_id', 'sender_id'], 'integer'],
            [['message','type'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['conversation_id'], 'exist', 'skipOnError' => true, 'targetClass' => Conversations::class, 'targetAttribute' => ['conversation_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'conversation_id' => \Yii::t('app', 'Conversation ID'),
            'sender_id' => \Yii::t('app', 'Sender ID'),
            'message' => \Yii::t('app', 'Message'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'type' => \Yii::t('app', 'type'),
        ];
    }

    /**
     * Gets query for [[Conversation]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getConversation()
    {
        return $this->hasOne(Conversations::class, ['id' => 'conversation_id']);
    }

    /**
     * Gets query for [[MessageReads]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMessageReads()
    {
        return $this->hasOne(MessageReads::class, ['message_id' => 'id']);
    }

    /**
     * Gets query for [[MessageUser]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'sender_id']);
    }

    public function getFiles()
    {
        return $this->hasMany(MessageFiles::class, ['message_id' => 'id']);
    }

}
