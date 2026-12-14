<?php

namespace common\models;

use common\components\StatusList;
use Symfony\Component\VarDumper\Cloner\Data;
use Yii;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $auth_key
 * @property string $password_hash
 * @property string|null $password_reset_token
 * @property string $email
 * @property string $first_name
 * @property string $last_name
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $verification_token
 */
class Student extends \yii\db\ActiveRecord
{

    const MAX_COURSE = 5;

    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;
    public const STATUS_REJECTED = 2;


//    public $password;
    public $first_name;
    public $last_name;
    public $phone;
    public $course;

    public $password;
    public $chair;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 10],
            [['email'], 'required'],
            [['status', 'created_at', 'updated_at'], 'integer'],
            [['password_reset_token', 'email', 'verification_token'], 'string', 'max' => 255],
            [['email'], 'unique'],
            [['email'], 'email'],
            [['password_reset_token'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'auth_key' => \Yii::t('app', 'Auth Key'),
            'password' => \Yii::t('app', 'Password'),
            'password_hash' => \Yii::t('app', 'Password Hash'),
            'password_reset_token' => \Yii::t('app', 'Password Reset Token'),
            'email' => \Yii::t('app', 'Email'),
            'status' => \Yii::t('app', 'Status'),
            'first_name' => \Yii::t('app', 'First name'),
            'last_name' => \Yii::t('app', 'Last name'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'verification_token' => \Yii::t('app', 'Verification Token'),
            'phone' => \Yii::t('app', 'Phone'),
            'course' => \Yii::t('app', 'Course'),
            'chair' => \Yii::t('app', 'Chair'),
        ];
    }

    public static function statusOptions(): array
    {
        return [
            StatusList::STATUS_ACTIVE => \Yii::t('app', 'Published'),
            StatusList::STATUS_PENDING => \Yii::t('app', 'Pending'),
        ];
    }


    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {

            $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            $this->auth_key = Yii::$app->security->generateRandomString();
            $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
            $this->created_at = time();
            $this->updated_at = time();

        } else {

            $this->password_hash = Yii::$app->security->generatePasswordHash($this->password);
            $this->auth_key = Yii::$app->security->generateRandomString();
            $this->verification_token = Yii::$app->security->generateRandomString() . '_' . time();
            $this->updated_at = time();

        }

        return true;
    }

    /**
     * Sends confirmation email to user
     * @param \common\models\User $user user model to with email should be send
     * @return bool whether the email was sent
     */
    public function sendEmail($user)
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }

    public function getAdditional()
    {
        return $this->hasOne(UserAdditionalData::class, ['user_id' => 'id']);
    }

    public function getFaculty()
    {
        return $this->hasOne(UserFacultyChairLcp::class, ['user_id' => 'id']);
    }

    public function getStatusLabel(): string
    {
        return self::statusOptions()[$this->status] ?? \Yii::t('app', 'Unknown');
    }
}
