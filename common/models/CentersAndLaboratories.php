<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "centers_and_laboratories".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string|null $url
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property CentersAndLaboratoriesMl[] $centersAndLaboratoriesMls
 */
class CentersAndLaboratories extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'centers_and_laboratories';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['url', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['pos'], 'default', 'value' => 0],
            [['status', 'pos', 'created_at', 'updated_at'], 'integer'],
            [['url'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Pos'),
            'url' => \Yii::t('app', 'Url'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(CentersAndLaboratoriesMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }

    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {
            $this->created_at = time();
        } else {

        }

        return true;
    }

}
