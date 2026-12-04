<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "statute".
 *
 * @property int $id
 * @property int $status
 * @property string|null $file
 * @property int $created_at
 * @property int|null $update_at
 *
 * @property StatuteMl[] $statuteMls
 */
class Statute extends \yii\db\ActiveRecord
{

    const PER_PAGE = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'statute';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file', 'updated_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 0],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['file'], 'string', 'max' => 255],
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
            'file' => 'File',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[StatuteMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(StatuteMl::class, ['parent_id' => 'id'])->indexBy('lang');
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
