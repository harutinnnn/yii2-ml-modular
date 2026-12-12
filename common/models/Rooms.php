<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "rooms".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property int $capacity
 * @property string|null $img
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property RoomsBoocking[] $roomsBoockings
 * @property RoomsMl[] $roomsMls
 */
class Rooms extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'rooms';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['img', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['pos'], 'default', 'value' => 0],
            [['capacity'], 'required'],
            [['status', 'pos', 'capacity', 'created_at', 'updated_at'], 'integer'],
            [['img'], 'string', 'max' => 255],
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
            'capacity' => 'Capacity',
            'img' => 'Img',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[RoomsBoockings]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRoomsBoockings()
    {
        return $this->hasMany(RoomsBoocking::class, ['room_id' => 'id']);
    }

    /**
     * Gets query for [[RoomsMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(RoomsMl::class, ['parent_id' => 'id'])->indexBy('lang');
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
