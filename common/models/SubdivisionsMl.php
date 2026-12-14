<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "subdivisions_ml".
 *
 * @property int $id
 * @property int $parent_id
 * @property resource $lang
 * @property string $title
 *
 * @property Subdivisions $parent
 */
class SubdivisionsMl extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subdivisions_ml';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['parent_id', 'lang', 'title'], 'required'],
            [['parent_id'], 'integer'],
            [['lang'], 'string', 'max' => 8],
            [['title'], 'string', 'max' => 255],
            [['parent_id', 'lang'], 'unique', 'targetAttribute' => ['parent_id', 'lang']],
            [['parent_id'], 'exist', 'skipOnError' => true, 'targetClass' => Subdivisions::class, 'targetAttribute' => ['parent_id' => 'id']],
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
        ];
    }

    /**
     * Gets query for [[Parent]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParent()
    {
        return $this->hasOne(Subdivisions::class, ['id' => 'parent_id']);
    }

}
