<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "user_admission_data".
 *
 * @property int $id
 * @property int $user_id
 * @property int $education_level
 * @property int $educational_programs
 * @property int $created_at
 * @property int $updated_at
 *
 * @property User $user
 */
class UserAdmissionData extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_admission_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_id', 'education_level', 'educational_programs'], 'required'],
            [['user_id', 'education_level', 'educational_programs'], 'integer'],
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
            'user_id' => \Yii::t('app', 'User ID'),
            'education_level' => \Yii::t('app', 'Education Level'),
            'educational_programs' => \Yii::t('app', 'Educational Programs'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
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

    public function sendEmail($user): bool
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($user->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }

    public function sendAdminForRegisterApplicant($user, $additional): bool
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'admission/applicantRegistered-html', 'text' => 'admission/applicantRegistered-text'],
                ['user' => $user, 'additional' => $additional]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($user->contact_email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }



    public function sendAdminForRegisterStudent($user, $additional,$pass): bool
    {

        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'admission/studentRegistered-html', 'text' => 'admission/applicantRegistered-text'],
                ['user' => $user, 'additional' => $additional, 'pass' => $pass]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($user->contact_email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();


    }

}
