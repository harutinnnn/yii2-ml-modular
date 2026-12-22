<?php

namespace frontend\controllers;

use common\components\EmailHelper;
use common\components\PasswordHelper;
use common\components\StatusList;
use common\components\UserRoles;
use common\helpers\I18n;
use common\models\EducationalPrograms;
use common\models\EducationLevels;
use common\models\Menu;
use common\models\PageBlockItem;
use common\models\User;
use common\models\UserAdditionalData;
use common\models\UserAdmissionData;
use frontend\models\AdmissionForm;
use frontend\models\StudentRegistrationForm;
use Yii;
use yii\db\Exception;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

/**
 * Site controller
 */
class AdmissionController extends MyController
{

    public function actionIndex()
    {

        $educationLevels = EducationLevels::find()->where(
            [
                'as_edu_level' => StatusList::STATUS_PUBLISHED,
                'status' => EducationLevels::STATUS_PUBLISHED
            ]
        )->orderBy(['pos' => SORT_ASC])->all();


        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }

        $mIds = ArrayHelper::getColumn($educationLevels, 'm_id');
        $levelAttachedMenus = [];

        if (!empty($mIds)) {
            $levelAttachedMenus = ArrayHelper::map(Menu::find()->where(['in', 'id', $mIds])->all(), 'id', function ($model) {
                return $model;
            });
        }

        return $this->render('index',
            [
                'educationLevels' => $educationLevels,
                'pageBlockItems' => $pageBlockItems,
                'levelAttachedMenus' => $levelAttachedMenus,
            ]
        );

    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionOnlineApplication()
    {

        $admissionForm = new AdmissionForm();

        if ($admissionForm->load(Yii::$app->request->post()) && $admissionForm->validate()) {

            $transaction = Yii::$app->db->beginTransaction();

            try {


//                $uniqueEmail = EmailHelper::getUniqueEmail();
                $uniqueEmail = EmailHelper::generateUniqueEmail($admissionForm->name, $admissionForm->surname);


                $user = new User();
                $user->status = User::STATUS_PENDING;
                $user->email = $uniqueEmail;
                $user->contact_email = $admissionForm->contact_email;
                $user->generateAuthKey();

                $password = Yii::$app->security->generateRandomString(12);

                $user->setPassword($password);

                if ($user->save()) {


                    $auth = Yii::$app->authManager;

                    $role = $auth->getRole(UserRoles::APPLICANT);
                    $auth->assign($role, $user->id);

                    $additional = new UserAdditionalData();
                    $additional->first_name = $admissionForm->name;
                    $additional->dob = $admissionForm->dob;
                    $additional->last_name = $admissionForm->surname;
                    $additional->phone = $admissionForm->phone;
                    $additional->user_id = $user->id;

                    if (!$additional->save()) {
                        $transaction->rollBack();
                        throw new Exception("Some thong get wrong [UserAdditionalData]");
                    } else {
                        $userAdmissionData = new UserAdmissionData();
                        $userAdmissionData->user_id = $user->id;
                        $userAdmissionData->education_level = $admissionForm->education_level;
                        $userAdmissionData->educational_programs = $admissionForm->educational_programs;
                        $userAdmissionData->created_at = time();
                        $userAdmissionData->updated_at = time();

                        if (!$userAdmissionData->save()) {
                            $transaction->rollBack();
                            throw new Exception("Some thong get wrong [UserAdmissionData]");
                        }

                        $transaction->commit();


                        //TODO send email...?
//                        $userAdmissionData->sendEmail($user);
                        $userAdmissionData->sendAdminForRegisterApplicant($user, $additional);
                        Yii::$app->session->setFlash('admission_successfully_sent', 'Yor admission successfully sent!');

                        return $this->redirect([Yii::$app->globalData->lang . '/online-application']);
                    }

                } else {
                    $transaction->rollBack();
                    throw new Exception("Some thong get wrong [User]");
                }
            } catch (\Throwable $e) {

                $transaction->rollBack();
                throw $e; // or handle the error appropriately
            }
        }

        return $this->render('online-application',
            [
                'model' => $admissionForm,
                'education_levels' => ArrayHelper::map(EducationLevels::find()->where(['status' => EducationLevels::STATUS_PUBLISHED])->all(),
                    'id',
                    function ($educationLevel) {
                        return $educationLevel->getTranslation(Yii::$app->globalData->lang)->title;
                    }),
            ]);
    }

    public function actionEducationPrograms()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $id = Yii::$app->request->get('id');
        $programms = ArrayHelper::map(EducationalPrograms::find()->where(
            [
                'education_level' => intval($id),
                'status' => EducationalPrograms::STATUS_PUBLISHED
            ]
        )->all(), 'id', function ($model) {
            return $model->getTranslation(Yii::$app->globalData->lang)->title;
        });

        return $programms;
    }

    public function actionAdmissionInfo()
    {

        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }

        return $this->render('admission-info',
            [
                'pageBlockItems' => $pageBlockItems
            ]
        );
    }

    public function actionStudentRegistration()
    {

        //user_additional_data
        $studentRegistrationForm = new StudentRegistrationForm();

        $submitted = $studentRegistrationForm->load(Yii::$app->request->post());

        if ($submitted) {
            $studentRegistrationForm->uploadFile = UploadedFile::getInstance($studentRegistrationForm, 'uploadFile');
        }

        if ($submitted && $studentRegistrationForm->validate()) {

            $transaction = Yii::$app->db->beginTransaction();
            $identityDocumentPath = null;
            $registrationCommitted = false;

            try {

                $uniqueEmail = EmailHelper::generateUniqueEmail($studentRegistrationForm->surname, $studentRegistrationForm->name);

                $pass = PasswordHelper::generate(8, 3);
                $passHash = Yii::$app->security->generatePasswordHash($pass);

                $user = new User();
                $user->status = User::STATUS_PENDING;
                $user->email = $uniqueEmail;
                $user->contact_email = $studentRegistrationForm->contact_email;
                $user->generateAuthKey();

                $user->password_hash = $passHash;
                $user->password = $passHash;

                $password = Yii::$app->security->generateRandomString(12);

                $user->setPassword($password);

                if ($user->save()) {

                    $auth = Yii::$app->authManager;

                    $role = $auth->getRole(UserRoles::STUDENT);
                    $auth->assign($role, $user->id);

                    $additional = new UserAdditionalData();
                    $additional->first_name = $studentRegistrationForm->name;
                    $additional->course = 1;
                    $additional->dob = $studentRegistrationForm->dob;
                    $additional->last_name = $studentRegistrationForm->surname;
                    $additional->phone = $studentRegistrationForm->phone;
                    $additional->user_id = $user->id;
                    $additional->faculty = null;
                    $additional->chair = null;

                    $directory = Yii::getAlias('@frontend/web/uploads/identity-documents');
                    if (!FileHelper::createDirectory($directory, 0700)) {
                        throw new \RuntimeException('Unable to create the identity document directory.');
                    }

                    $filename = Yii::$app->security->generateRandomString(32) . '.' . strtolower($studentRegistrationForm->uploadFile->extension);
                    $identityDocumentPath = $directory . '/' . $filename;
                    if (!$studentRegistrationForm->uploadFile->saveAs($identityDocumentPath)) {
                        throw new \RuntimeException('Unable to save the identity document.');
                    }
                    $additional->identity_document = '/uploads/identity-documents/' . $filename;

                    if (!$additional->save()) {

                        $transaction->rollBack();
                        throw new Exception("Some thing get wrong [UserAdditionalData]");
                    } else {
                        $userAdmissionData = new UserAdmissionData();
                        $userAdmissionData->user_id = $user->id;
                        $userAdmissionData->education_level = $studentRegistrationForm->education_level;
                        $userAdmissionData->educational_programs = $studentRegistrationForm->educational_programs;
                        $userAdmissionData->created_at = time();
                        $userAdmissionData->updated_at = time();

                        if (!$userAdmissionData->save()) {
                            $transaction->rollBack();
                            throw new Exception("Some thong get wrong [UserAdmissionData]");
                        }

                        $transaction->commit();

                        $registrationCommitted = true;
                        $userAdmissionData->sendAdminForRegisterStudent($user, $additional, $pass);

                        //TODO send emai to admin?

                        Yii::$app->session->setFlash('registration_successfully_sent', 'Yor admission successfully sent!');

                        return $this->refresh();
                    }

                } else {
                    $transaction->rollBack();
                    throw new Exception("Some thong get wrong [User]");
                }

            } catch (\Throwable $e) {

                if ($transaction->isActive) {
                    $transaction->rollBack();
                }
                if (!$registrationCommitted && $identityDocumentPath !== null && is_file($identityDocumentPath)) {
                    unlink($identityDocumentPath);
                }
                throw $e; // or handle the error appropriately
            }
        }

        return $this->render('student-registration',
            [
                'model' => $studentRegistrationForm,
                'education_levels' => ArrayHelper::map(EducationLevels::find()->where(['status' => EducationLevels::STATUS_PUBLISHED])->all(),
                    'id',
                    function ($educationLevel) {
                        return $educationLevel->getTranslation(Yii::$app->globalData->lang)->title;
                    }),
            ]);
    }
}
