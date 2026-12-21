<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $status
 * @property string|null $image
 * @property string $date
 * @property string $time
 * @property int $event_places
 * @property string $registration_close_date
 * @property int $created_at
 * @property int $updated_at
 * @property int $past_24_hour
 * @property int $past_1_hour
 * @property int $registration_closed
 *
 * @property EventsMl[] $translations
 */
class Events extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;
    public const PER_PAGE = 10;

    public static function tableName(): string
    {
        return 'events';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['status', 'date', 'time'], 'required'],
            [['status','registration_closed', 'event_places', 'past_24_hour', 'past_1_hour'], 'integer'],
            [['past_1_hour', 'past_1_hour'], 'default', 'value' => 0],
            [['image', 'date', 'time'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'registration_closed' => \Yii::t('app', 'registration_closed'),
            'image' => \Yii::t('app', 'Image'),
            'date' => \Yii::t('app', 'Date'),
            'time' => \Yii::t('app', 'Time'),
            'event_places' => \Yii::t('app', 'Event places'),
            'registration_close_date' => \Yii::t('app', 'Registration close date'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'past_24_hour' => \Yii::t('app', 'past_24_hour'),
            'past_1_hour' => \Yii::t('app', 'past_1_hour'),
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_PENDING => \Yii::t('app', 'Pending'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'Published'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(EventsMl::class, ['events_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?EventsMl
    {
        $translations = $this->translations;

        return $translations[$lang] ?? null;
    }

    public function getDisplayTitle(): string
    {
        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        if ($defaultLanguage) {
            $translation = $this->getTranslation($defaultLanguage);
            if ($translation !== null && $translation->title !== '') {
                return $translation->title;
            }
        }

        foreach ($this->translations as $translation) {
            if ($translation->title !== '') {
                return $translation->title;
            }
        }

        return \Yii::t('app', 'Untitled');
    }

    public function getStatusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? \Yii::t('app', 'Unknown');
    }
}
