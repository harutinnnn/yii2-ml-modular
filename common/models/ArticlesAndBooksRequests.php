<?php

namespace common\models;

use common\components\StatusList;
use Yii;

/**
 * This is the model class for table "articles_and_books_requests".
 *
 * @property int $id
 * @property int $user_id
 * @property int $status
 * @property string $title
 * @property string $type
 * @property string $authors
 * @property int $publication_year
 * @property string|null $magazine_publisher
 * @property string|null $publication_link
 * @property string|null $doi
 * @property string|null $base
 * @property string|null $lang
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class ArticlesAndBooksRequests extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TYPE_ARTICLE = 'article';
    const TYPE_BOOK = 'book';
    const BASE_LOCAL_BASE = 'local_base';
    const BASE_SCOPUS = 'scopus';
    const BASE_WEB_OF_SCIENCE = 'web_of_science';
    const BASE_OTHER_INTERNATIONAL = 'other_international';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'articles_and_books_requests';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            ['status', 'default', 'value' => StatusList::STATUS_PENDING],
            ['status', 'in', 'range' => [StatusList::STATUS_ACTIVE, StatusList::STATUS_INACTIVE, StatusList::STATUS_DELETED, StatusList::STATUS_PENDING, StatusList::STATUS_REJECTED]],
            [['magazine_publisher', 'publication_link', 'doi', 'created_at', 'updated_at'], 'default', 'value' => null],
            [['type'], 'default', 'value' => 'article'],
            [['base'], 'default', 'value' => 'local_base'],
            [['user_id', 'title', 'authors', 'publication_year'], 'required'],
            [['type', 'base', 'lang'], 'string'],
            [['user_id', 'publication_year', 'created_at', 'updated_at'], 'integer'],
            [['publication_year'], 'integer', 'min' => 1000, 'max' => date('Y')],
            [['title', 'authors', 'magazine_publisher', 'publication_link', 'doi'], 'string', 'max' => 255],
            ['type', 'in', 'range' => array_keys(self::optsType())],
            ['base', 'in', 'range' => array_keys(self::optsBase())],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'user_id' => \Yii::t('app', 'User'),
            'title' => \Yii::t('app', 'Title'),
            'type' => \Yii::t('app', 'Type'),
            'authors' => \Yii::t('app', 'Authors'),
            'publication_year' => \Yii::t('app', 'Publication Year'),
            'magazine_publisher' => \Yii::t('app', 'Magazine Publisher'),
            'publication_link' => \Yii::t('app', 'Publication Link'),
            'doi' => \Yii::t('app', 'Doi'),
            'base' => \Yii::t('app', 'Base'),
            'lang' => \Yii::t('app', 'Language'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }


    /**
     * column type ENUM value labels
     * @return string[]
     */
    public static function optsType()
    {
        return [
            self::TYPE_ARTICLE => \Yii::t('app', 'Article'),
            self::TYPE_BOOK => \Yii::t('app', 'Book'),
        ];
    }

    /**
     * column base ENUM value labels
     * @return string[]
     */
    public static function optsBase()
    {
        return [
            self::BASE_LOCAL_BASE => \Yii::t('app', 'Local database'),
            self::BASE_SCOPUS => \Yii::t('app', 'Scopus'),
            self::BASE_WEB_OF_SCIENCE => \Yii::t('app', 'Web of Science'),
            self::BASE_OTHER_INTERNATIONAL => \Yii::t('app', 'Other international database'),
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
