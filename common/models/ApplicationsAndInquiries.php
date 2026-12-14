<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "applications_and_inquiries".
 *
 * @property int $id
 * @property int $user_id
 * @property string|null $type
 * @property string $subject
 * @property string $description
 * @property int $created_at
 * @property int $updated_at
 */
class ApplicationsAndInquiries extends \yii\db\ActiveRecord
{

    /**
     * ENUM field values
     */
    const TYPE_APPLICATION = 'application';
    const TYPE_REPORT = 'report';
    const TYPE_COMPLAINT = 'complaint';
    const TYPE_SUGGESTION = 'suggestion';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'applications_and_inquiries';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type'], 'default', 'value' => null],
            [['user_id', 'subject', 'description'], 'required'],
            [['user_id','created_at','updated_at'], 'integer'],
            [['type'], 'string'],
            [['subject', 'description'], 'string', 'max' => 255],
            ['type', 'in', 'range' => array_keys(self::getTypes())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'user_id' => \Yii::t('app', 'User ID'),
            'type' => \Yii::t('app', 'Type'),
            'subject' => \Yii::t('app', 'Subject'),
            'description' => \Yii::t('app', 'Description'),
        ];
    }




    public static function getTypes()
    {
        return [
            self::TYPE_APPLICATION => \Yii::t('app', 'Application'),
            self::TYPE_REPORT => \Yii::t('app', 'Report'),
            self::TYPE_COMPLAINT => \Yii::t('app', 'Complaint'),
            self::TYPE_SUGGESTION => \Yii::t('app', 'Suggestion'),

        ];
    }
}
