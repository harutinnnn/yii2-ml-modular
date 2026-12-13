<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "journal_contact_submitions".
 *
 * @property int $id
 * @property string $full_name
 * @property string $email
 * @property string|null $orcid
 * @property string $article_title
 * @property string|null $language
 * @property string $file
 */
class JournalContactSubmitions extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'journal_contact_submitions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['orcid', 'language'], 'default', 'value' => null],
            [['full_name', 'email', 'article_title', 'file'], 'required'],
            [['full_name', 'email', 'orcid', 'article_title', 'file'], 'string', 'max' => 255],
            [['language'], 'string', 'max' => 8],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'Full Name',
            'email' => 'Email',
            'orcid' => 'Orcid',
            'article_title' => 'Article Title',
            'language' => 'Language',
            'file' => 'File',
        ];
    }

}
