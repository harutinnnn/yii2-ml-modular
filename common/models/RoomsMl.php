<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "rooms_ml".
 *
 * @property int $id
 * @property int $parent_id
 * @property string $lang
 * @property string $title
 * @property string|null $text
 * @property string|null $building
 * @property string|null $equipment
 *
 * @property Rooms $parent
 */
class RoomsMl extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rooms_ml';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['text', 'building', 'equipment'], 'default', 'value' => null],
            [['parent_id', 'lang', 'title'], 'required'],
            [['parent_id'], 'integer'],
            [['lang'], 'string', 'max' => 8],
            [['title', 'text', 'building', 'equipment'], 'string', 'max' => 255],
            [['parent_id', 'lang'], 'unique', 'targetAttribute' => ['parent_id', 'lang']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Rooms::class, 'targetAttribute' => ['parent_id' => 'id']],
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
            'building' => \Yii::t('app', 'Building'),
            'equipment' => \Yii::t('app', 'Equipment'),
        ];
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Rooms::class, ['id' => 'parent_id']);
    }

}
