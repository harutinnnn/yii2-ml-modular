<?php

namespace frontend\controllers;

use common\components\EmailHelper;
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
use Yii;
use yii\db\Exception;
use yii\helpers\ArrayHelper;

/**
 * Site controller
 */
class AdmissionController extends MyController
{

    public function actionIndex()
    {

        $educationLevels = EducationLevels::find()->where(['as_edu_level' => StatusList::STATUS_PUBLISHED])->orderBy(['pos' => SORT_ASC])->all();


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
            $isError = false;

            try {


                $uniqueEmail = EmailHelper::getUniqueEmail();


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
                'education_levels' => ArrayHelper::map(EducationLevels::find()->all(),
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

        $programms = ArrayHelper::map(EducationalPrograms::find()->where(['education_level' => intval($id)])->all(), 'id', function ($model) {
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
}
