<?php

namespace common\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property int $educational_program_id
 * @property string $lang
 * @property string $title
 * @property string $desc
 * @property string|null $img
 * @property string|null $doc_about_program
 * @property string|null $doc_educational_program_guide
 * @property string|null $doc_subject_list
 * @property string|null $doc_subject_list_remote
 *
 * @property EducationalPrograms $education_programs
 */
class EducationalProgramsMl extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'educational_programs_ml';
    }

    public function rules(): array
    {
        return [
            [['educational_program_id', 'lang', 'title','desc'], 'required'],
            [['educational_program_id'], 'integer'],
            [['lang'], 'string', 'max' => 8],
            [['title','doc_about_program','doc_educational_program_guide','doc_subject_list','doc_subject_list_remote'], 'string', 'max' => 255],
            [['desc'], 'string'],
            [['educational_program_id', 'lang'], 'unique', 'targetAttribute' => ['educational_program_id', 'lang']],
            [['educational_program_id'], 'exist', 'targetClass' => EducationalPrograms::class, 'targetAttribute' => ['educational_program_id' => 'id']],
            [['img'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'educational_program_id' => \Yii::t('app', 'Education Program'),
            'lang' => \Yii::t('app', 'Language'),
            'title' => \Yii::t('app', 'Title'),
            'desc' => \Yii::t('app', 'Description'),
            'img' => \Yii::t('app', 'Image'),
            'doc_about_program' => \Yii::t('app', 'Document about program'),
            'doc_educational_program_guide' => \Yii::t('app', 'Document educational program guide'),
            'doc_subject_list' => \Yii::t('app', 'Document subject list'),
            'doc_subject_list_remote' => \Yii::t('app', 'Document subject list remote'),

        ];
    }

    public function getEducationalPrograms()
    {
        return $this->hasOne(EducationalPrograms::class, ['id' => 'educational_program_id']);
    }
}
