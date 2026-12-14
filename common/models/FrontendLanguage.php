<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $key
 * @property int $status
 * @property string $type
 * @property int $created_at
 * @property int $updated_at
 *
 * @property FrontendLanguageMl[] $translations
 */
class FrontendLanguage extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;

    public const TYPE_CONTENT = 'content';
    public const TYPE_LABEL = 'label';

    public static function tableName(): string
    {
        return 'frontend_languages';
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
            [['key', 'status', 'type'], 'required'],
            [['status'], 'integer'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['key'], 'string', 'max' => 255],
            [['key'], 'unique'],
            [['type'], 'in', 'range' => array_keys(self::typeOptions())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'key' => \Yii::t('app', 'Key'),
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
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

    public static function typeOptions(): array
    {
        return [
            self::TYPE_CONTENT => \Yii::t('app', 'Content'),
            self::TYPE_LABEL => \Yii::t('app', 'Label'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(FrontendLanguageMl::class, ['frontend_language_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?FrontendLanguageMl
    {
        $translations = $this->translations;

        return $translations[$lang] ?? null;
    }

    public function getDisplayKey(): string
    {
        return $this->key ?: 'No key';
    }

    public function getStatusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? \Yii::t('app', 'Unknown');
    }

    public function getTypeLabel(): string
    {
        return self::typeOptions()[$this->type] ?? \Yii::t('app', 'Unknown');
    }

    public function getDisplayTitle(): string
    {
        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        if ($defaultLanguage) {
            $translation = $this->getTranslation($defaultLanguage);
            if ($translation !== null && $translation->text !== '') {
                return $translation->text;
            }
        }

        foreach ($this->translations as $translation) {
            if ($translation->text !== '') {
                return $translation->text;
            }
        }

        return \Yii::t('app', 'Untitled');
    }
}
