<?php

namespace backend\modules\education\controllers;

use backend\modules\education\models\ScheduleForm;
use backend\modules\education\models\ScheduleSearch;
use backend\modules\education\models\EducationPlanForm;
use backend\modules\education\models\EducationPlanSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\Chairs;
use common\models\EducationPlan;
use common\models\Faculties;
use common\models\Language;
use common\models\Schedule;
use common\models\TranslationModel;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ScheduleController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['teacher', 'admin'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                    'upload-image' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new ScheduleSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'levels' => \yii\helpers\ArrayHelper::map(\common\models\EducationLevels::find()->all(), 'id', function ($level) {
                return $level->getDisplayTitle();
            }),
            'faculties' => ArrayHelper::map(Faculties::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            }),
            'chairs' => ArrayHelper::map(Chairs::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            })
        ],
        );
    }

    public function actionCreate(): string|Response
    {
        $form = new ScheduleForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'ScheduleForm',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education program created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $form,
            'levels' => \yii\helpers\ArrayHelper::map(\common\models\EducationLevels::find()->all(), 'id', function ($level) {
                return $level->getDisplayTitle();
            }),
            'langList' => ArrayHelper::map(Language::find()->all(), 'code', 'code'), 'faculties' => ArrayHelper::map(Faculties::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            }),
            'chairs' => ArrayHelper::map(Chairs::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            })
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new ScheduleForm($this->findModel($id));

        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'ScheduleForm',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education program updated.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $form,
            'levels' => \yii\helpers\ArrayHelper::map(\common\models\EducationLevels::find()->all(), 'id', function ($level) {
                return $level->getDisplayTitle();
            }),
            'langList' => ArrayHelper::map(Language::find()->all(), 'code', 'code'),
            'faculties' => ArrayHelper::map(Faculties::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            }),
            'chairs' => ArrayHelper::map(Chairs::find()->all(), 'id', function ($faculty) {
                return TranslationModel::getTranslation($faculty, 'en');
            })
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'ScheduleForm',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();
        Yii::$app->session->setFlash('success', 'Education program deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Schedule
    {
        $model = Schedule::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested Education program does not exist.');
        }

        return $model;
    }
}
