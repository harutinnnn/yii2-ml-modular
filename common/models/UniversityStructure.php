<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "university_structure".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string|null $url
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property UniversityStructureMl[] $universityStructureMls
 */
class UniversityStructure extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'university_structure';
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
            'status' => Yii::t('app', 'status'),
            'pos' => Yii::t('app','position'),
            'url' => Yii::t('app','url'),
            'created_at' => Yii::t('app', 'created_at'),
            'updated_at' => Yii::t('app', 'updated_at'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(UniversityStructureMl::class, ['parent_id' => 'id'])->indexBy('lang');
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
