<?php

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "conferences_and_seminars".
 *
 * @property int $id
 * @property int $status
 * @property string|null $image
 * @property string $date
 * @property string|null $time
 * @property int $created_at
 * @property int $updated_at
 * @property int $event_places
 * @property string|null $registration_close_date
 *
 * @property EventsMl[] $translations
 */
class ConferencesAndSeminars extends \yii\db\ActiveRecord
{

    const PER_PAGE = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'conferences_and_seminars';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['image', 'time', 'registration_close_date'], 'default', 'value' => null],
            [['event_places'], 'default', 'value' => 0],
            [['status', 'event_places'], 'integer'],
            [['date', 'time', 'registration_close_date'], 'safe'],
            [['image'], 'string', 'max' => 255],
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
            'image' => 'Image',
            'date' => 'Date',
            'time' => 'Time',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'event_places' => 'Event Places',
            'registration_close_date' => 'Registration Close Date',
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(ConferencesAndSeminarsMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }
}
