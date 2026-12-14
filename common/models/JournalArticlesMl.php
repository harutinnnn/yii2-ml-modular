<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "journal_articles_ml".
 *
 * @property int $id
 * @property int $article_id
 * @property string $lang
 * @property string $title
 * @property string|null $abstract
 * @property string|null $keywords
 * @property string $description
 *
 * @property JournalArticles $article
 */
class JournalArticlesMl extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journal_articles_ml';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['abstract', 'keywords','description'], 'default'],
            [['article_id', 'lang', 'title'], 'required'],
            [['article_id'], 'integer'],
            [['abstract', 'keywords','description'], 'string'],
            [['lang'], 'string', 'max' => 3],
            [['title'], 'string', 'max' => 255],
            [['article_id', 'lang'], 'unique', 'targetAttribute' => ['article_id', 'lang']],
            [['article_id'], 'exist', 'skipOnError' => true, 'targetClass' => JournalArticles::class, 'targetAttribute' => ['article_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'article_id' => \Yii::t('app', 'Article ID'),
            'lang' => \Yii::t('app', 'Lang'),
            'title' => \Yii::t('app', 'Title'),
            'abstract' => \Yii::t('app', 'Abstract'),
            'keywords' => \Yii::t('app', 'Keywords'),
            'description' => \Yii::t('app', 'Description'),
        ];
    }

    /**
     * Gets query for [[Article]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getArticle()
    {
        return $this->hasOne(JournalArticles::class, ['id' => 'article_id']);
    }

}
