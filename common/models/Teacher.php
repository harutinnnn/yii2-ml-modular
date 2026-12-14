<?php

namespace common\models;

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
class Teacher extends \yii\db\ActiveRecord
{

    public const STATUS_DELETED = 0;
    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;
    public const STATUS_REJECTED = 2;

    public $first_name;
    public $last_name;
    public $middle_name;
    public $phone;
    public $teacher_academic_degree;
    public $teacher_position;
    public $faculty;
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
            [['first_name', 'middle_name', 'last_name', 'teacher_academic_degree', 'teacher_position', 'phone', 'contact_email',], 'string'],
            [['status', 'created_at', 'faculty', 'chair', 'updated_at'], 'integer'],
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

            'middle_name' => \Yii::t('app', 'Middle Name'),
            'phone' => \Yii::t('app', 'Phone'),
            'teacher_academic_degree' => \Yii::t('app', 'Academic degree'),
            'teacher_position' => \Yii::t('app', 'Teacher position'),
            'faculty' => \Yii::t('app', 'Faculty'),
            'chair' => \Yii::t('app', 'Chair'),
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_INACTIVE => \Yii::t('app', 'Pending'),
            self::STATUS_ACTIVE => \Yii::t('app', 'Published'),
            self::STATUS_REJECTED => \Yii::t('app', 'Rejected'),
        ];
    }

    /**
     * Sends confirmation email to user
     * @param \common\models\User $user user model to with email should be send
     * @return bool whether the email was sent
     */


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
