<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "statute".
 *
 * @property int $id
 * @property int $status
 * @property string|null $file
 * @property int $created_at
 * @property int|null $updated_at
 * @property string|null $type
 * @property int|null $year
 * @property int|null $category_id
 * @property int|null $p_id
 *
 * @property StatuteMl[] $statuteMls
 */
class Statute extends \yii\db\ActiveRecord
{

    const TYPE_STATUTE = 'statute';
    const TYPE_INTERNAL_REGULATIONS = 'internal_regulations';
    const TYPE_STRATEGIC_PLANS = 'strategic_plans';
    const TYPE_QUALITY_ASSURANCE_SYSTEM = 'quality_assurance_system';
    const TYPE_REPORTS = 'reports';
    const TYPE_INTERNATIONAL_ACCREDITATION = 'international_accreditation';
    const TYPE_BUDGET_AND_REPORTS = 'budget_and_reports';
    const TYPE_PROCUREMENT = 'procurement';
    const TYPE_JOB_VACANCIES = 'job_vacancies';

    const PER_PAGE = 10;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'statute';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['file', 'updated_at','category_id'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'statute'],
            [['status'], 'default', 'value' => 0],
            [['p_id'], 'default', 'value' => null],
            [['type'], 'string'],
            [['year'], 'integer'],
            [['year'], 'default', 'value' => null],
            [['status', 'created_at', 'updated_at','category_id','p_id'], 'integer'],
            [['file'], 'string', 'max' => 255],
            ['type', 'in', 'range' => array_keys(self::optsType())],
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
            'file' => \Yii::t('app', 'File'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'year' => \Yii::t('app', 'year'),
            "category_id" => \Yii::t('app', 'Category'),
            "p_id" => \Yii::t('app', 'parent_category'),
        ];
    }

    /**
     * Gets query for [[StatuteMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(StatuteMl::class, ['parent_id' => 'id'])->indexBy('lang');
    }


    public function getNodes()
    {
        return $this->hasMany(Statute::class, ['p_id' => 'id']);
    }

    /**
     * column type ENUM value labels
     * @return string[]
     */
    public static function optsType()
    {
        return [
            self::TYPE_STATUTE => \Yii::t('app', 'Statute'),
            self::TYPE_INTERNAL_REGULATIONS => \Yii::t('app', 'Internal regulations'),
            self::TYPE_STRATEGIC_PLANS => \Yii::t('app', 'Strategic plans'),
            self::TYPE_QUALITY_ASSURANCE_SYSTEM => \Yii::t('app', 'Quality assurance system'),
            self::TYPE_REPORTS => \Yii::t('app', 'Reports'),
            self::TYPE_INTERNATIONAL_ACCREDITATION => \Yii::t('app', 'International accreditation'),
            self::TYPE_BUDGET_AND_REPORTS => \Yii::t('app', 'Budget and reports'),
            self::TYPE_PROCUREMENT => \Yii::t('app', 'Procurement'),
            self::TYPE_JOB_VACANCIES => \Yii::t('app', 'Job vacancies'),
        ];
    }

    public static function getTypeLabel($type = null): string
    {

        if ($type === null) {
            return self::optsType();
        }

        return self::optsType()[$type] ?? \Yii::t('app', 'Unknown');
    }

    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {
            $this->created_at = time();
            $this->updated_at = time();
        } else {
            $this->updated_at = time();
        }

        return true;
    }

    public static function checkSlugType($documentType)
    {

        switch ($documentType) {
            case 'statute':
                return self::TYPE_STATUTE;
                break;
            case 'internal-settings':
                return self::TYPE_INTERNAL_REGULATIONS;
                break;
            case 'strategic-plans':
                return self::TYPE_STRATEGIC_PLANS;
                break;
            case 'quality-system':
                return self::TYPE_QUALITY_ASSURANCE_SYSTEM;
                break;
            case 'reports':
                return self::TYPE_REPORTS;
                break;
            case 'international-accreditation':
                return self::TYPE_INTERNATIONAL_ACCREDITATION;
                break;
            case 'budget-and-reports':
                return self::TYPE_BUDGET_AND_REPORTS;
                break;
            case 'contact-procurement':
                return self::TYPE_PROCUREMENT;
                break;
            case 'jobs':
                return self::TYPE_JOB_VACANCIES;
                break;
            default:
                return false;
        }
    }

}
