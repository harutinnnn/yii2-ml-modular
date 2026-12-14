<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "schedule".
 *
 * @property int $id
 * @property int $year
 * @property int $course
 * @property string $file
 * @property int $faculty_id
 * @property int $chair_id
 * @property int $status
 *
 * @property Chairs $chair
 * @property Faculties $faculty
 * @property ScheduleMl[] $translations
 */
class Schedule extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'schedule';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['course'], 'default', 'value' => 0],
            [['year', 'course', 'faculty_id', 'chair_id','status'], 'integer'],
            [['faculty_id', 'chair_id','status'], 'required'],
            [['year', 'course', 'faculty_id', 'chair_id'], 'unique', 'targetAttribute' => ['year', 'course', 'faculty_id', 'chair_id']],
            [['faculty_id'], 'exist', 'skipOnError' => true, 'targetClass' => Faculties::class, 'targetAttribute' => ['faculty_id' => 'id']],
            [['chair_id'], 'exist', 'skipOnError' => true, 'targetClass' => Chairs::class, 'targetAttribute' => ['chair_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'year' => \Yii::t('app', 'Year'),
            'course' => \Yii::t('app', 'Course'),
            'file' => \Yii::t('app', 'File'),
            'faculty_id' => \Yii::t('app', 'Faculty ID'),
            'chair_id' => \Yii::t('app', 'Chair ID'),
            'status' => \Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Chair]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChair()
    {
        return $this->hasOne(Chairs::class, ['id' => 'chair_id']);
    }

    /**
     * Gets query for [[Faculty]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFaculty()
    {
        return $this->hasOne(Faculties::class, ['id' => 'faculty_id']);
    }

    /**
     * Gets query for [[ScheduleMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(ScheduleMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }


}
