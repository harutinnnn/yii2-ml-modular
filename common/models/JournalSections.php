<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "journal_sections".
 *
 * @property int $id
 * @property int $journal_id
 * @property string $journal_section_type
 * @property int $status
 *
 * @property Journal $journal
 * @property ChairsMl[] $translations
 */
class JournalSections extends \yii\db\ActiveRecord
{

    /**
     * Statuses
     */
    const STATUS_ACTIVE = 1;
    const STATUS_INACTIVE = 0;

    /**
     * ENUM field values
     */

    const JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS = 'manuscript_requirements';
    const JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES = 'reference_formatting_guidelines';
    const JOURNAL_PURPOSE_AND_VISION = 'purpose_and_vision';
    const JOURNAL_PUBLICATION_POLICIES = 'publication_policies';
    const JOURNAL_INDEXING = 'indexing';
    const JOURNAL_EDITOR_IN_CHIEF = 'editor_in_chief';
    const JOURNAL_INTERNATIONAL_COUNCIL = 'international_council';
    const JOURNAL_HEADINGS = 'headings';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journal_sections';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 0],
            [['journal_id', 'journal_section_type'], 'required'],
            [['journal_id', 'status'], 'integer'],
            [['journal_section_type'], 'string'],
            ['journal_section_type', 'in', 'range' => array_keys(self::optsJournalSectionType())],
            [['journal_id', 'journal_section_type'], 'unique', 'targetAttribute' => ['journal_id', 'journal_section_type']],
            [['journal_id'], 'exist', 'skipOnError' => true, 'targetClass' => Journal::class, 'targetAttribute' => ['journal_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'journal_id' => \Yii::t('app', 'Journal'),
            'journal_section_type' => \Yii::t('app', 'Journal Section Type'),
            'status' => \Yii::t('app', 'Status'),
        ];
    }

    /**
     * Gets query for [[Journal]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJournal()
    {
        return $this->hasOne(Journal::class, ['id' => 'journal_id']);
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_INACTIVE => \Yii::t('app', 'Pending'),
            self::STATUS_ACTIVE => \Yii::t('app', 'Published'),
        ];
    }

    /**
     * column journal_section_type ENUM value labels
     * @return string[]
     */

    public static function optsJournalSectionType()
    {
        return [
            self::JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS => self::JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS,
            self::JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES => self::JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES,
            self::JOURNAL_PURPOSE_AND_VISION => self::JOURNAL_PURPOSE_AND_VISION,
            self::JOURNAL_PUBLICATION_POLICIES => self::JOURNAL_PUBLICATION_POLICIES,
            self::JOURNAL_INDEXING => self::JOURNAL_INDEXING,
            self::JOURNAL_EDITOR_IN_CHIEF => self::JOURNAL_EDITOR_IN_CHIEF,
            self::JOURNAL_INTERNATIONAL_COUNCIL => self::JOURNAL_INTERNATIONAL_COUNCIL,
            self::JOURNAL_HEADINGS => self::JOURNAL_HEADINGS,
        ];
    }

    public static function getTypesLabels(): array
    {
        return
            [
                self::JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS => \Yii::t('app', 'Manuscript requirements'),
                self::JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES => \Yii::t('app', 'Reference formatting guidelines'),
                self::JOURNAL_PURPOSE_AND_VISION => \Yii::t('app', 'Purpose and vision'),
                self::JOURNAL_PUBLICATION_POLICIES => \Yii::t('app', 'Publication policies'),
                self::JOURNAL_INDEXING => \Yii::t('app', 'Indexing'),
                self::JOURNAL_EDITOR_IN_CHIEF => \Yii::t('app', 'Editor in chief'),
                self::JOURNAL_INTERNATIONAL_COUNCIL => \Yii::t('app', 'International council'),
                self::JOURNAL_HEADINGS => \Yii::t('app', 'Headings'),
            ];
    }

    /**
     * @return string
     */
    public function displayJournalSectionType()
    {
        return self::optsJournalSectionType()[$this->journal_section_type];
    }


    public function getLanguages(): array
    {
        if ($this->_languages === null) {
            $this->_languages = Language::find()
                ->where(['is_active' => 1])
                ->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])
                ->all();
        }

        return $this->_languages;
    }


    public function getTranslations()
    {
        return $this->hasMany(JournalSectionsMl::class, ['journal_section_id' => 'id'])->indexBy('lang');
    }

    public function getTranslation(string $lang): ?JournalSectionsMl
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
}
