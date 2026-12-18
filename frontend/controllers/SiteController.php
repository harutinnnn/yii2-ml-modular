<?php

namespace frontend\controllers;

use backend\modules\user\models\ApplicantForm;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\Chairs;
use common\models\EducationLevels;
use common\models\Events;
use common\models\EventsMl;
use common\models\Faculties;
use common\models\Menu;
use common\models\News;
use common\models\NewsMl;
use common\models\User;
use frontend\models\ResendVerificationEmailForm;
use frontend\models\VerifyEmailForm;
use Yii;
use yii\base\InvalidArgumentException;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use frontend\models\ContactForm;
use yii\web\Response;

/**
 * Site controller
 */
class SiteController extends MyController
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['logout', 'signup'],
                'rules' => [
                    [
                        'actions' => ['signup'],
                        'allow' => true,
                        'roles' => ['?'],
                    ],
                    [
                        'actions' => ['logout'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => \yii\web\ErrorAction::class,
            ],
            'captcha' => [
                'class' => \yii\captcha\CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $educationLevels = EducationLevels::find()->where(['as_edu_level' => 1,'status' => EducationLevels::STATUS_PUBLISHED])->all();

        $mIds = ArrayHelper::getColumn($educationLevels, 'm_id');
        $levelAttachedMenus = [];

        if (!empty($mIds)) {
            $levelAttachedMenus = ArrayHelper::map(Menu::find()->where(['in', 'id', $mIds])->all(), 'id', function ($model) {
                return $model;
            });
        }


        $latestNews = News::find()
            ->innerJoin(
                NewsMl::tableName(),
                NewsMl::tableName() . '.news_id = ' . News::tableName() . '.id AND ' . NewsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"'
            )->where(
                ['status' => StatusList::STATUS_PUBLISHED]
            )
            ->orderBy(['created_at' => SORT_DESC])->limit(3)->all();


        $events = Events::find()
            ->innerJoin(EventsMl::tableName(), EventsMl::tableName() . '.events_id = ' . Events::tableName() . '.id AND ' . EventsMl::tableName() . '.lang = "' . \Yii::$app->globalData->lang . '"')
            ->where(['status' => Events::STATUS_PUBLISHED])->limit(3)->all();


        return $this->render('index',
            [
                'facultiesCount' => Faculties::find()->count(),
                'chairCount' => Chairs::find()->count(),
                'educationLevels' => $educationLevels,
                "levelAttachedMenus" => $levelAttachedMenus,
                'latestNews' => $latestNews,
                'events' => $events
            ]);
    }

    /**
     * Logs in a user.
     *
     * @return mixed
     */
    public function actionLogin()
    {
        $this->layout = 'login';


        if (!Yii::$app->user->isGuest) {
            return LoginForm::userRoleAndRedirect(Yii::$app->user->identity->id, $this, Yii::$app->session->get('userType'));
        }

        $model = new LoginForm();

        $model->scenario = LoginForm::SCENARIO_TYPE_REQUIRED;

        if ($model->load(Yii::$app->request->post()) && $model->login()) {

            LoginForm::userRoleAndRedirect(Yii::$app->user->identity->id, $this, $model->usertype);
        }

        $model->password = '';

        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logs out the current user.
     *
     * @return mixed
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return mixed
     */
    public function actionContact()
    {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('contact', [
            'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return mixed
     */
    public function actionAbout()
    {
        return $this->render('about');
    }

    /**
     * Signs user up.
     *
     * @return mixed
     */
    public function actionSignup()
    {
        $model = new SignupForm();
        if ($model->load(Yii::$app->request->post()) && $model->signup()) {
            Yii::$app->session->setFlash('success', 'Thank you for registration. Please check your inbox for verification email.');
            return $this->goHome();
        }

        return $this->render('signup', [
            'model' => $model,
        ]);
    }

    /**
     * Requests password reset.
     *
     * @return mixed
     */
    public function actionRequestPasswordReset()
    {
        $this->layout = 'login';

        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');

                return $this->redirect('/'.Yii::$app->globalData->lang.'/login');
            }

            Yii::$app->session->setFlash('error', 'Sorry, we are unable to reset password for the provided email address.');
        }

        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }

    /**
     * Resets password.
     *
     * @param string $token
     * @return mixed
     * @throws BadRequestHttpException
     */
    public function actionResetPassword($token)
    {
        $this->layout = 'login';
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {
            Yii::$app->session->setFlash('success', 'New password saved.');

            return $this->goHome();
        }

        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

    /**
     * Verify email address
     *
     * @param string $token
     * @return yii\web\Response
     * @throws BadRequestHttpException
     */
    public function actionVerifyEmail($token)
    {

        $user = User::find()->where(['verification_token' => $token])->one();
        try {
            $model = new VerifyEmailForm($token);

        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }


        if ($model->verifyEmail()) {
            Yii::$app->session->setFlash('success', 'Your email has been confirmed!');
            $roles = Yii::$app->authManager->getRolesByUser($user->id);


            if (!empty($roles)) {

                if (isset($roles[UserRoles::ADMINISTRATIVE_STAFF])) {

//                    return $this->redirect('/' . Yii::$app->globalData->lang . '/lecturers/personal-dashboard');
                    return $this->redirect('/' . Yii::$app->globalData->lang . '/lecturers/teacher-login');

                } else if (isset($roles[UserRoles::STUDENT])) {

                    return $this->redirect('/' . Yii::$app->globalData->lang . '/student/student-personal-dashboard');

                }
            }


//            return $this->goHome();
        }

        Yii::$app->session->setFlash('error', 'Sorry, we are unable to verify your account with provided token.');
        return $this->goHome();
    }

    /**
     * Resend verification email
     *
     * @return mixed
     */
    public function actionResendVerificationEmail()
    {
        $model = new ResendVerificationEmailForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {
                Yii::$app->session->setFlash('success', 'Check your email for further instructions.');
                return $this->goHome();
            }
            Yii::$app->session->setFlash('error', 'Sorry, we are unable to resend verification email for the provided email address.');
        }

        return $this->render('resendVerificationEmail', [
            'model' => $model
        ]);
    }


    public function actionApplicant()
    {
        $model = new ApplicantForm();
        $model->scenario = ApplicantForm::SCENARIO_CREATE;
        $model->chair_id = 0;
        $model->status = ApplicantForm::STATUS_INACTIVE;


        if ($this->request->isPost) {

            if ($model->load($this->request->post()) && $model->registerApplicant()) {
                Yii::$app->session->setFlash('success', 'Applicant updated.');
                return $this->redirect(['site/applicant', 'id' => $model->id]);
            }
        }


        return $this->render('applicant', [
            'model' => $model,
        ]);
    }

    /**
     * @return array
     * @throws \yii\web\BadRequestHttpException
     */
    public function actionGetChairs(): array
    {

        if (!Yii::$app->request->isAjax) {
            throw new \yii\web\BadRequestHttpException('Invalid request.');
        }

        Yii::$app->response->format = Response::FORMAT_JSON;

        return Chairs::getFalcultiesKeyVal(intval($this->request->get('faculty_id')));
    }


    public function actionEmailTest($email)
    {


        try {

            return Yii::$app->mailer->compose()
                ->setTo($email)
                ->setFrom(['noreply@dev.asue.am' => 'Harutyun'])
                ->setSubject('Test email')
                ->setTextBody("Test email body")
                ->send();


        } catch (\Throwable $e) {
            return $e->getMessage();
        }


    }

}
