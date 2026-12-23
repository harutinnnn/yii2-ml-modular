<?php

namespace backend\modules\user\models;

use common\components\PasswordHelper;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\Chairs;
use common\models\Faculties;
use common\models\Teacher;
use common\models\UserAdditionalData;
use common\models\UserFacultyChairLcp;
use Yii;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * This is the model class for table "user".
 *
 * @property string $first_name
 * @property string $middle_name
 * @property string $last_name
 * @property string $phone
 * @property string $email
 * @property int $is_teacher
 * @property string $contact_email
 * @property string $teacher_academic_degree
 * @property string $teacher_position
 * @property string $profession
 * @property int $faculty
 * @property int $chair
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 * @property string $image
 */
class TeacherForm extends \yii\base\Model
{
    const SCENARIO_CREATE = 'create';
    const SCENARIO_UPDATE = 'update';

    public ?Teacher $user = null;
    public ?UserAdditionalData $additional = null;
    public ?UserFacultyChairLcp $userFacultyChairLcp = null;

    public $id;
    public $first_name;
    public $middle_name;
    public $last_name;
    public $phone;
    public $email;
    public $is_teacher;
    public $contact_email;
    public $teacher_academic_degree;
    public $teacher_position;
    public $profession;
    public $faculty;
    public $chair;
    public $status;
    public $created_at;
    public $updated_at;
    public $verification_token;
    public $image;
    /** @var UploadedFile|null */
    public $imageFile;

    public $faculty_title;
    public $chair_title;

    public const STATUS_INACTIVE = 9;
    public const STATUS_ACTIVE = 10;


    public function __construct(?Teacher $user = null, $config = [])
    {

        $this->user = $user;
        parent::__construct($config);


        if ($this->user !== null) {

            $this->id = (int)$this->user->id;
            $this->first_name = (string)$user->additional->first_name;
            $this->middle_name = (string)$user->additional->middle_name;
            $this->last_name = (string)$user->additional->last_name ?? "";
            $this->phone = (string)$user->additional->phone ?? "";
            $this->email = (string)$user->email;
            $this->is_teacher = (int)$user->is_teacher;
            $this->contact_email = (string)$user->contact_email;
            $this->teacher_academic_degree = (string)$user->additional->teacher_academic_degree ?? "";
            $this->teacher_position = (string)$user->additional->teacher_position ?? "";
            $this->profession = (string)$user->additional->profession ?? "";
            $this->faculty = (int)$user->additional->faculty;
            $this->chair = (int)$user->additional->chair;
            $this->status = (int)$this->user->status;
            $this->created_at = $user->created_at;
            $this->updated_at = $user->updated_at;
            $this->image = $user->image;

            if ($user->additional) {
                $this->faculty = (int)$user->additional->faculty ?? 0;
                $this->chair = (int)$user->additional->chair ?? 0;

                $faculty = Faculties::find()->where(['id' => $this->faculty])->one();
                $this->faculty_title = $faculty->getDisplayTitle();

                $chair = Chairs::find()->where(['id' => $this->chair])->one();
                $this->chair_title = $chair->getDisplayTitle();

            } else {
                $this->faculty = 0;
                $this->chair = 0;
            }

            $this->additional = $user->additional;
        }
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();

        $scenarios[self::SCENARIO_CREATE] = [
            'first_name',
            'middle_name',
            'last_name',
            'phone',
            'email',
            'is_teacher',
            'contact_email',
            'teacher_academic_degree',
            'teacher_position',
            'profession',
            'faculty',
            'chair',
            'status',
            '!imageFile',
        ];

        $scenarios[self::SCENARIO_UPDATE] = [
            'first_name',
            'middle_name',
            'last_name',
            'phone',
            'email',
            'is_teacher',
            'contact_email',
            'teacher_academic_degree',
            'teacher_position',
            'profession',
            'faculty',
            'chair',
            'status',
            '!imageFile',
        ];

        return $scenarios;
    }

    public static function tableName()
    {
        return 'user';
    }

    /**
     * {@inheritdoc}
     */
    public function rules(): array
    {
        return [
            [['status'], 'default', 'value' => 10],
            [['imageFile'], 'image', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp']],
            [['first_name', 'middle_name', 'last_name', 'teacher_academic_degree', 'teacher_position', 'profession', 'faculty', 'chair', 'phone', 'contact_email',], 'required'],
            [['first_name', 'middle_name', 'last_name', 'teacher_academic_degree', 'teacher_position', 'profession', 'phone', 'contact_email',], 'string'],
            [['status', 'created_at', 'faculty', 'chair', 'updated_at', 'is_teacher'], 'integer'],

            [['email'], 'string', 'max' => 255, 'on' => self::SCENARIO_CREATE],
            [['email'], 'required', 'on' => self::SCENARIO_CREATE],
            ['email', 'email', 'on' => self::SCENARIO_CREATE],
            ['contact_email', 'email'],

            [
                'email',
                'unique',
                'targetClass' => Teacher::class,
                'targetAttribute' => 'email',
                'message' => \Yii::t('app', 'This email has already been taken.'),
                'on' => self::SCENARIO_CREATE
            ],
            [
                'contact_email',
                'unique',
                'targetClass' => Teacher::class,
                'targetAttribute' => 'contact_email',
                'filter' => function ($query) {
                    if ($this->id) {
                        $query->andWhere(['<>', 'id', $this->id]);
                    }
                },
                'message' => \Yii::t('app', 'This email has already been taken.'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels(): array
    {
        return [
            'first_name' => \Yii::t('app', 'First name'),
            'middle_name' => \Yii::t('app', 'Middle name'),
            'last_name' => \Yii::t('app', 'Last name'),
            'phone' => \Yii::t('app', 'Phone'),
            'email' => \Yii::t('app', 'email_login'),
            'is_teacher' => \Yii::t('app', 'Is teacher'),
            'contact_email' => \Yii::t('app', 'Contact email'),
            'teacher_academic_degree' => \Yii::t('app', 'Academic degree'),
            'teacher_position' => \Yii::t('app', 'Teacher position'),
            'profession' => \Yii::t('app', 'Profession'),
            'faculty' => \Yii::t('app', 'Faculty'),
            'chair' => \Yii::t('app', 'Chair'),
            'status' => \Yii::t('app', 'Status'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
            'id' => \Yii::t('app', 'ID'),
            'verification_token' => \Yii::t('app', 'Verification Token'),
            'faculty_title' => \Yii::t('app', 'Faculty'),
            'chair_title' => \Yii::t('app', 'Chair'),
            'imageFile' => \Yii::t('app', 'Image'),
        ];
    }

    public static function statusOptions(): array
    {
        return [
            self::STATUS_INACTIVE => \Yii::t('app', 'Pending'),
            self::STATUS_ACTIVE => \Yii::t('app', 'Published'),
        ];
    }

    public function createTeacher(): ?bool
    {

        if (!$this->validate()) {
            return null;
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {

            $pass = PasswordHelper::generate(8, 3);

            $user = $this->user ?? new Teacher();
            $user->status = StatusList::STATUS_INACTIVE;
            $user->email = $this->email;
            $user->is_teacher = $this->is_teacher ? 1 : 0;
            $user->contact_email = $this->contact_email;
            $passHash = Yii::$app->security->generatePasswordHash($pass);
            $user->password_hash = $passHash;
            $user->auth_key = Yii::$app->security->generateRandomString();
            $user->created_at = time();
            $user->updated_at = time();
            $user->verification_token = Yii::$app->security->generateRandomString() . '_' . time();

            if (!$this->uploadImage($user)) {
                $transaction->rollBack();
                return false;
            }

            if ($user->save()) {

                $auth = Yii::$app->authManager;
                $role = $auth->getRole(UserRoles::ADMINISTRATIVE_STAFF);
                $auth->assign($role, $user->id);


                $additional = new UserAdditionalData();
                $additional->first_name = $this->first_name;
                $additional->middle_name = $this->middle_name;
                $additional->last_name = $this->last_name;
                $additional->teacher_academic_degree = $this->teacher_academic_degree;
                $additional->teacher_position = $this->teacher_position;
                $additional->profession = $this->profession;
                $additional->faculty = $this->faculty;
                $additional->chair = $this->chair;
                $additional->phone = $this->phone;
                $additional->user_id = $user->id;

                if (!$additional->save()) {

                    foreach ($additional->getErrors() as $attribute => $errors) {
                        foreach ($errors as $error) {
                            $this->addError($attribute, $error);
                        }
                    }

                    $transaction->rollBack();
                    return false;
                }

            } else {
                foreach ($user->getErrors() as $attribute => $errors) {
                    foreach ($errors as $error) {
                        $this->addError($attribute, $error);
                    }
                }

                $transaction->rollBack();
                return false;
            }


            $this->sendEmail($user, $pass);
            $this->id = $user->id;
            $transaction->commit();

            return true;

        } catch (\Throwable $e) {

            $transaction->rollBack();
            throw $e; // or handle the error appropriately
        }
    }

    public function updateTeacher()
    {
        if (!$this->validate()) {
            return null;
        }


        $transaction = Yii::$app->db->beginTransaction();

        try {

            $user = $this->user ?? new Teacher();
            $user->status = $this->status;
            $user->is_teacher = $this->is_teacher ? 1 : 0;
            $user->updated_at = time();

            if (!$this->uploadImage($user)) {
                $transaction->rollBack();
                return false;
            }

            if ($user->save()) {

                $additional = $this->additional ?? new UserAdditionalData();
                $additional->first_name = $this->first_name;
                $additional->middle_name = $this->middle_name;
                $additional->last_name = $this->last_name;
                $additional->teacher_academic_degree = $this->teacher_academic_degree;
                $additional->teacher_position = $this->teacher_position;
                $additional->profession = $this->profession;
                $additional->faculty = $this->faculty;
                $additional->chair = $this->chair;
                $additional->phone = $this->phone;
                $additional->user_id = $user->id;
                $additional->user_id = $user->id;


                if (!$additional->save()) {

                    foreach ($additional->getErrors() as $attribute => $errors) {
                        foreach ($errors as $error) {
                            $this->addError($attribute, $error);
                        }
                    }

                    $transaction->rollBack();

                    return false;
                }

                if ($this->status == Teacher::STATUS_ACTIVE) {
                    //TODO email


                } else if ($this->status == Teacher::STATUS_REJECTED) {
                    //TODO email


                }

            } else {

                foreach ($user->getErrors() as $attribute => $errors) {
                    foreach ($errors as $error) {
                        $this->addError($attribute, $error);
                    }
                }

                $transaction->rollBack();

                return false;
            }


            $this->id = $user->id;
            $transaction->commit();
            return true;

        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e; // or handle the error appropriately
        }
    }

    protected function uploadImage(Teacher $user): bool
    {
        if ($this->imageFile === null) {
            return true;
        }

        $basePath = Yii::getAlias('@uploads/teachers');
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $this->imageFile->extension;

        if (!$this->imageFile->saveAs($basePath . '/' . $name)) {
            $this->addError('imageFile', Yii::t('app', 'Unable to upload image.'));
            return false;
        }

        $user->image = Yii::getAlias('@uploadUrl/teachers') . '/' . $name;
        return true;
    }

    public function sendEmail($user, $pass): bool
    {
        return Yii::$app
            ->mailer
            ->compose(
                ['html' => 'emailVerify-html', 'text' => 'emailVerify-text'],
                ['user' => $user, 'pass' => $pass]
            )
            ->setFrom([Yii::$app->params['supportEmail'] => Yii::$app->name . ' robot'])
            ->setTo($this->contact_email)
            ->setSubject('Account registration at ' . Yii::$app->name)
            ->send();
    }
}
