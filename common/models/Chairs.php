<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $status
 * @property int $faculty_id
 * @property int $pos
 * @property string|null $image
 * @property int $created_at
 * @property int $updated_at
 *
 * @property ChairsMl[] $translations
 * @property ChairEducationProgrammLcp $chairEducationProgrammLcp
 */
class Chairs extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_PUBLISHED = 1;

    public static function tableName(): string
    {
        return 'chairs';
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
            [['status','pos','faculty_id'], 'required'],
            [['status','pos','faculty_id'], 'integer'],
            [['image'], 'string'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'faculty_id' => \Yii::t('app', 'Faculty'),
            'pos' => \Yii::t('app', 'Position'),
            'image' => \Yii::t('app', 'Image'),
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
        return $this->hasMany(ChairsMl::class, ['chair_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?ChairsMl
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


    public static function getFalcultiesKeyVal($id)
    {

        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        $faculties = Chairs::find()
            ->alias('ec')
            ->joinWith('translations ect')
            ->groupBy('ec.id')
            ->where(['ec.faculty_id' => $id])
            ->all();


        $facultiesTmp = [];
        foreach ($faculties as $faculty) {
            $facultiesTmp[$faculty->id] = $faculty->translations[$defaultLanguage]->title;
        }
        return $facultiesTmp;
    }

    /**
     * Gets query for [[ChairEducationProgrammLcp]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChairEducationProgrammLcp()
    {
        return $this->hasMany(ChairEducationProgrammLcp::class, ['chair_id' => 'id']);
    }

    /**
     * Gets query for [[ChairEducationProgrammLcp]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChairStaff()
    {
        return $this->hasMany(ChairStaffLcp::class, ['chair_id' => 'id']);
    }


    public function getDepartmentHead()
    {
        return $this->hasOne(User::class, ['id' => 'head_of_department']);
    }
}
