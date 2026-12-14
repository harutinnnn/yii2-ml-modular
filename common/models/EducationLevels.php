<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string $img
 * @property int $as_edu_level
 * @property int $m_id
 * @property int $created_at
 * @property int $updated_at
 *
 * @property EducationLevelsMl[] $translations
 */
class EducationLevels extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;

    public static function tableName(): string
    {
        return 'education_levels';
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
            [['status','pos','as_edu_level'], 'required'],
            [['status','pos','as_edu_level','m_id'], 'integer'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Position'),
            'img' => \Yii::t('app', 'Image'),
            'as_edu_level' => \Yii::t('app', 'As edu level'),
            'm_id' => \Yii::t('app', 'Menu item'),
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
        return $this->hasMany(EducationLevelsMl::class, ['education_level_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?EducationLevelsMl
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

    /**
     * Gets query for [[EducationalPrograms]].
     * @return \yii\db\ActiveQuery
     */
    public function getEducationalPrograms()
    {
        return $this->hasMany(EducationalPrograms::class, ['education_level' => 'id']);
    }

    public static function getFalcultiesKeyVal()
    {

        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        $faculties = EducationLevels::find()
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
