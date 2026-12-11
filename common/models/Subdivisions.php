<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "subdivisions".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string $phone
 * @property string $email
 * @property string $url
 * @property int $created_at
 * @property int $updated_at
 *
 * @property SubdivisionsMl[] $subdivisionsMls
 */
class Subdivisions extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'subdivisions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['pos'], 'default', 'value' => 0],
            [['status', 'phone', 'email', 'url'], 'required'],
            [['status', 'pos', 'created_at', 'updated_at'], 'integer'],
            [['phone', 'email', 'url'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'status' => 'Status',
            'pos' => 'Pos',
            'phone' => 'Phone',
            'email' => 'Email',
            'url' => 'Url',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }


    /**
     * Gets query for [[SubdivisionsMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(SubdivisionsMl::class, ['parent_id' => 'id'])->indexBy('lang');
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

}
