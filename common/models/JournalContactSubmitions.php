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
 * @property string $status
 * @property string $created_at
 * @property string $updated_at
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
            [['status'], 'default', 'value' => 0],
            [['full_name', 'email', 'article_title', 'file'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['full_name', 'email', 'orcid', 'article_title', 'file'], 'string', 'max' => 255],
            [['language'], 'string', 'max' => 8],
            [['status'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'full_name' => \Yii::t('app', 'Full Name'),
            'email' => \Yii::t('app', 'Email'),
            'orcid' => \Yii::t('app', 'Orcid'),
            'article_title' => \Yii::t('app', 'Article Title'),
            'language' => \Yii::t('app', 'Language'),
            'file' => \Yii::t('app', 'File'),
            'status' => \Yii::t('app', 'Status'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }


    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if (!$insert) {

            $this->sendEmail();
        }

        return true;
    }

    public function sendEmail()
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'journalReview-html', 'text' => 'journalReview-text'],
                ['model' => $this]
            )
            ->setFrom([Yii::$app->globalData->settings['journal_contact_email'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Journal status update ' . Yii::$app->name)
            ->send();
    }

}
