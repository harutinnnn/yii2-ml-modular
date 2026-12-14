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
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'image' => \Yii::t('app', 'Image'),
            'date' => \Yii::t('app', 'Date'),
            'time' => \Yii::t('app', 'Time'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'event_places' => \Yii::t('app', 'Event Places'),
            'registration_close_date' => \Yii::t('app', 'Registration Close Date'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(ConferencesAndSeminarsMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }
}
