<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "journal_articles".
 *
 * @property int $id
 * @property int $journal_id
 * @property int $number_id
 * @property string|null $doi
 * @property int|null $first_page
 * @property int|null $last_page
 * @property string|null $received_at
 * @property string|null $accepted_at
 * @property string|null $published_at
 * @property string|null $status
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $abstract
 * @property string|null $keywords
 * @property string|null $pdf_file
 * @property string|null $doi_suffix
 *
 * @property ArticleAuthors[] $articleAuthors
 * @property User[] $authors
 * @property Journal $journal
 * @property JournalArticlesMl[] $translations
 */
class JournalArticles extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const STATUS_SUBMITTED = 'submitted';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_REVISION_REQUIRED = 'revision_required';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REJECTED = 'rejected';
    const STATUS_PUBLISHED = 'published';
    const STATUS_ARCHIVED = 'archived';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journal_articles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['doi', 'first_page', 'last_page', 'received_at', 'accepted_at', 'published_at', 'abstract', 'keywords', 'pdf_file'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'submitted'],
            [['journal_id', 'number_id'], 'required'],
            [['journal_id', 'number_id', 'first_page', 'last_page'], 'integer'],
            [['received_at', 'accepted_at', 'published_at', 'created_at', 'updated_at'], 'safe'],
            [['status', 'abstract', 'keywords'], 'string'],
            [['doi', 'pdf_file', 'doi_suffix'], 'string', 'max' => 255],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
            [['journal_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => Journal::class,
                'targetAttribute' => ['journal_id' => 'id']
            ],
            [['number_id'],
                'exist',
                'skipOnError' => true,
                'targetClass' => JournalNumbers::class,
                'targetAttribute' => ['number_id' => 'id']
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'journal_id' => \Yii::t('app', 'Journal ID'),
            'number_id' => \Yii::t('app', 'Number ID'),
            'doi' => \Yii::t('app', 'Doi'),
            'first_page' => \Yii::t('app', 'First Page'),
            'last_page' => \Yii::t('app', 'Last Page'),
            'received_at' => \Yii::t('app', 'Received At'),
            'accepted_at' => \Yii::t('app', 'Accepted At'),
            'published_at' => \Yii::t('app', 'Published At'),
            'status' => \Yii::t('app', 'Status'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'abstract' => \Yii::t('app', 'Abstract'),
            'keywords' => \Yii::t('app', 'Keywords'),
            'pdf_file' => \Yii::t('app', 'Pdf File'),
            'doi_suffix' => \Yii::t('app', 'Doi suffix'),
        ];
    }

    /**
     * Gets query for [[ArticleAuthors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArticleAuthors()
    {
        return $this->hasMany(ArticleAuthors::class, ['article_id' => 'id']);
    }

    /**
     * Gets query for [[Authors]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAuthors()
    {
        return $this->hasMany(User::class, ['id' => 'author_id'])->viaTable('article_authors', ['article_id' => 'id']);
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

    /**
     * Gets query for [[JournalArticlesMls]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslations()
    {
        return $this->hasMany(JournalArticlesMl::class, ['article_id' => 'id'])->indexBy(['lang']);
    }

    public function getTranslation(string $lang): ?JournalArticlesMl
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
    public static function optsStatus()
    {
        return [
            self::STATUS_SUBMITTED => \Yii::t('app', 'submitted'),
            self::STATUS_UNDER_REVIEW => \Yii::t('app', 'under_review'),
            self::STATUS_REVISION_REQUIRED => \Yii::t('app', 'revision_required'),
            self::STATUS_ACCEPTED => \Yii::t('app', 'accepted'),
            self::STATUS_REJECTED => \Yii::t('app', 'rejected'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'published'),
            self::STATUS_ARCHIVED => \Yii::t('app', 'archived'),
        ];
    }

    public static function statusLabels()
    {
        return [
            self::STATUS_SUBMITTED => \Yii::t('app', 'Submitted'),
            self::STATUS_UNDER_REVIEW => \Yii::t('app', 'Under review'),
            self::STATUS_REVISION_REQUIRED => \Yii::t('app', 'Revision required'),
            self::STATUS_ACCEPTED => \Yii::t('app', 'Accepted'),
            self::STATUS_REJECTED => \Yii::t('app', 'Rejected'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'Published'),
            self::STATUS_ARCHIVED => \Yii::t('app', 'Archived'),
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? \Yii::t('app', 'Unknown');
    }
    public static function getStatusLabelStatic($status): string
    {
        return self::statusLabels()[$status] ?? \Yii::t('app', 'Unknown');
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusSubmitted()
    {
        return $this->status === self::STATUS_SUBMITTED;
    }

    public function setStatusToSubmitted()
    {
        $this->status = self::STATUS_SUBMITTED;
    }

    /**
     * @return bool
     */
    public function isStatusUnderreview()
    {
        return $this->status === self::STATUS_UNDER_REVIEW;
    }

    public function setStatusToUnderreview()
    {
        $this->status = self::STATUS_UNDER_REVIEW;
    }

    /**
     * @return bool
     */
    public function isStatusRevisionrequired()
    {
        return $this->status === self::STATUS_REVISION_REQUIRED;
    }

    public function setStatusToRevisionrequired()
    {
        $this->status = self::STATUS_REVISION_REQUIRED;
    }

    /**
     * @return bool
     */
    public function isStatusAccepted()
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    public function setStatusToAccepted()
    {
        $this->status = self::STATUS_ACCEPTED;
    }

    /**
     * @return bool
     */
    public function isStatusRejected()
    {
        return $this->status === self::STATUS_REJECTED;
    }

    public function setStatusToRejected()
    {
        $this->status = self::STATUS_REJECTED;
    }

    /**
     * @return bool
     */
    public function isStatusPublished()
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function setStatusToPublished()
    {
        $this->status = self::STATUS_PUBLISHED;
    }

    /**
     * @return bool
     */
    public function isStatusArchived()
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    public function setStatusToArchived()
    {
        $this->status = self::STATUS_ARCHIVED;
    }

    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {

            if($this->status === self::STATUS_ACCEPTED) {
                $this->received_at = date('Y-m-d H:i:s');
            }

        } else {

            if($this->status === self::STATUS_PUBLISHED) {
                $this->published_at = date('Y-m-d H:i:s');
            }
            if($this->status === self::STATUS_ACCEPTED) {
                $this->accepted_at = date('Y-m-d H:i:s');
            }
        }

        return true;
    }
}
