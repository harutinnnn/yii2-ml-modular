<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "online_resources".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string|null $url
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property OnlineResourcesMl[] $translations
 */
class OnlineResources extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'online_resources';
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
            'id' => 'ID',
            'status' => 'Status',
            'pos' => 'Pos',
            'url' => 'Url',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(OnlineResourcesMl::class, ['parent_id' => 'id'])->indexBy('lang');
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
