<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "online_services_ml".
 *
 * @property int $id
 * @property int $parent_id
 * @property string $lang
 * @property string $title
 * @property string $text
 *
 * @property OnlineServices $parent
 */
class OnlineServicesMl extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'online_services_ml';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'lang', 'title','text'], 'required'],
            [['parent_id'], 'integer'],
            [['lang'], 'string', 'max' => 8],
            [['title','text'], 'string', 'max' => 255],
            [['parent_id', 'lang'], 'unique', 'targetAttribute' => ['parent_id', 'lang']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => OnlineServices::class, 'targetAttribute' => ['parent_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'parent_id' => 'Parent ID',
            'lang' => 'Lang',
            'title' => 'Title',
            'text' => 'Text',
        ];
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(OnlineServices::class, ['id' => 'parent_id']);
    }

}
