<?php

namespace common\models;

use common\components\DoiHelper;
use Yii;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "journal".
 *
 * @property int $id
 * @property int $year
 * @property int $number
 * @property string $doi_prefix
 * @property string|null $issn_print
 * @property string|null $issn_online
 * @property string|null $logo
 * @property string|null $cover_image
 * @property string|null $status
 * @property string|null $doi_suffix
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * @property JournalArticles[] $journalArticles
 * @property JournalMl[] $translations
 */
class Journal extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_ACTIVE = 'active';
    const STATUS_INACTIVE = 'inactive';

    const UPLOAD_DIR = 'journal';

    /**
     * {@inheritdoc}
     */
    public static function tableName(): string
    {
        return 'journal';
    }


    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['issn_print', 'issn_online', 'logo', 'cover_image'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'active'],
            [['year', 'number', 'doi_prefix'], 'required'],
            [['year', 'number'], 'integer'],
            [['status'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['doi_prefix', 'doi_suffix'], 'string', 'max' => 100],
            [['doi_prefix', 'doi_suffix'], 'unique'],
            [['issn_print', 'issn_online'], 'string', 'max' => 50],
            [['logo', 'cover_image'], 'string', 'max' => 255],
            ['status', 'in', 'range' => array_keys(self::statusOptions())],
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
            'number' => \Yii::t('app', 'Number'),
            'doi_prefix' => \Yii::t('app', 'Doi Prefix'),
            'issn_print' => \Yii::t('app', 'Issn Print'),
            'issn_online' => \Yii::t('app', 'Issn Online'),
            'logo' => \Yii::t('app', 'Logo'),
            'cover_image' => \Yii::t('app', 'Cover Image'),
            'status' => \Yii::t('app', 'Status'),
            'doi_suffix' => \Yii::t('app', 'Doi suffix'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[JournalArticles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJournalArticles()
    {
        return $this->hasMany(JournalArticles::class, ['journal_id' => 'id']);
    }

    public function getAuthors()
    {
        return $this->hasMany(JournalAuthorsLcp::class, ['journal_id' => 'id']);
    }

    /**
     * Gets query for [[JournalMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(JournalMl::class, ['journal_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?JournalMl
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


    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function statusOptions()
    {
        return [
            self::STATUS_ACTIVE => \Yii::t('app', 'active'),
            self::STATUS_INACTIVE => \Yii::t('app', 'inactive'),
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? \Yii::t('app', 'Unknown');
    }

    public function afterSave($insert, $changedAttributes): void
    {
        parent::afterSave($insert, $changedAttributes);

        if ($insert) {
            $this->updateAttributes([
                'doi_suffix' => DoiHelper::generateJournalDoiPrefix($this)
            ]);
        } else {
            if (!$this->doi_suffix) {
                $this->updateAttributes([
                    'doi_suffix' => DoiHelper::generateJournalDoiPrefix($this)
                ]);
            }
        }
    }

}
