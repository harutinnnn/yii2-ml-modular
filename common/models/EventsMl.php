<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $events_id
 * @property string $lang
 * @property string $title
 * @property string $text
 * @property string $place
 * @property string $organiser
 * @property string $contact
 * @property string $topic
 *
 * @property Events $events
 */
class EventsMl extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'events_ml';
    }

    public function rules(): array
    {
        return [
            [['events_id', 'lang', 'title','place','organiser','contact', 'text','topic'], 'required'],
            [['events_id'], 'integer'],
            [['text'], 'string'],
            [['lang'], 'string', 'max' => 8],
            [['title','place','organiser','contact','topic'], 'string', 'max' => 255],
            [['events_id', 'lang'], 'unique', 'targetAttribute' => ['events_id', 'lang']],
            [['events_id'], 'exist', 'targetClass' => Events::class, 'targetAttribute' => ['events_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'events_id' => \Yii::t('app', 'Events'),
            'lang' => \Yii::t('app', 'Language'),
            'title' => \Yii::t('app', 'Title'),
            'organiser' => \Yii::t('app', 'Organiser'),
            'place' => \Yii::t('app', 'Place'),
            'contact' => \Yii::t('app', 'Contact'),
            'topic' => \Yii::t('app', 'Topic'),
            'text' => \Yii::t('app', 'Text'),
        ];
    }

    public function getEvents()
    {
        return $this->hasOne(EventsMl::class, ['id' => 'events_id']);
    }
}
