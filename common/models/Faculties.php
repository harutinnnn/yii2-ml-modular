<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property int $created_at
 * @property int $updated_at
 *
 * @property int $dekan
 * @property int $sub_dekan
 * @property string|null $statute_file
 *
 * @property FacultiesMl[] $translations
 */
class Faculties extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;

    public static function tableName(): string
    {
        return 'faculties';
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
            [['status', 'pos'], 'required'],
            [['status', 'pos', 'dekan', 'sub_dekan'], 'integer'],
            [['sub_dekan','dekan'], 'default', 'value' => 0],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
            [['statute_file'], 'string', 'max' => 255],
            [['statute_file'], 'default', 'value' => null],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Position'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'dekan' => \Yii::t('app', 'Dekan'),
            'sub_dekan' => \Yii::t('app', 'Sub Dekan'),
            'statute_file' => \Yii::t('app', 'Statute File'),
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
        return $this->hasMany(FacultiesMl::class, ['faculty_id' => 'id'])->indexBy('lang');
    }

    public function getEducationLevels()
    {
        return $this->hasMany(FacultyEducationLevelsLcp::class, ['faculty_id' => 'id']);
    }

    public function getTranslation(string $lang): ?FacultiesMl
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

    public static function getFalcultiesKeyVal()
    {

        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        $faculties = Faculties::find()
            ->alias('ec')
            ->joinWith('translations ect')
            ->groupBy('ec.id')
            ->all();

        $facultiesTmp = [];
        foreach ($faculties as $faculty) {
            $facultiesTmp[$faculty->id] = $faculty->translations[$defaultLanguage]->title;
        }
        return $facultiesTmp;
    }
}
