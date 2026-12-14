<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "conferences_and_seminars_ml".
 *
 * @property int $id
 * @property int $parent_id
 * @property string $lang
 * @property string $title
 * @property string $text
 * @property string $place
 * @property string|null $organiser
 * @property string|null $contact
 * @property string|null $topic
 *
 * @property ConferencesAndSeminars $parent
 */
class ConferencesAndSeminarsMl extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'conferences_and_seminars_ml';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['organiser', 'contact', 'topic'], 'default', 'value' => null],
            [['parent_id', 'lang', 'title', 'text', 'place'], 'required'],
            [['parent_id'], 'integer'],
            [['text'], 'string'],
            [['lang'], 'string', 'max' => 8],
            [['title', 'place', 'organiser', 'contact', 'topic'], 'string', 'max' => 255],
            [['parent_id', 'lang'], 'unique', 'targetAttribute' => ['parent_id', 'lang']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => ConferencesAndSeminars::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'parent_id' => \Yii::t('app', 'Parent ID'),
            'lang' => \Yii::t('app', 'Lang'),
            'title' => \Yii::t('app', 'Title'),
            'text' => \Yii::t('app', 'Text'),
            'place' => \Yii::t('app', 'Place'),
            'organiser' => \Yii::t('app', 'Organiser'),
            'contact' => \Yii::t('app', 'Contact'),
            'topic' => \Yii::t('app', 'Topic'),
        ];
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(ConferencesAndSeminars::class, ['id' => 'parent_id']);
    }

}
