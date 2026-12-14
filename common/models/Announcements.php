<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $status
 * @property int $category_id
 * @property string|null $image
 * @property string $date
 * @property int $created_at
 * @property int $updated_at
 *
 * @property AnnouncementsMl[] $translations
 */
class Announcements extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;
    public const PER_PAGE = 10;

    public static function tableName(): string
    {
        return 'announcements';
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
            [['status','category_id','date'], 'required'],
            [['status','category_id'], 'integer'],
            [['image','date'], 'string', 'max' => 255],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'category_id' => \Yii::t('app', 'Category'),
            'image' => \Yii::t('app', 'Image'),
            'date' => \Yii::t('app', 'Date'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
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
        return $this->hasMany(AnnouncementsMl::class, ['announcements_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?AnnouncementsMl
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

    public function getCategory()
    {
        return $this->hasOne(NewsCategories::class, ['id' => 'category_id']);
    }

    public function getTags()
    {
        return $this->hasMany(AnnouncementTagsLcp::class, ['news_id' => 'id']);
    }
}
