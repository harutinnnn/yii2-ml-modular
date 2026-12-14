<?php

namespace backend\modules\faculties\controllers;

use backend\modules\faculties\models\FacultiesForm;
use backend\modules\faculties\models\FacultiesSearch;
use backend\modules\user\models\User;
use common\components\EntityTypes;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\ActionLogs;
use common\models\EducationLevels;
use common\models\Faculties;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class FacultyController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['admin'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {

        $searchModel = new FacultiesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new FacultiesForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Faculty',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Faculty created.');

            return $this->redirect(['index']);
        }

        $educationLevels  = EducationLevels::find()->where(['as_edu_level' => StatusList::STATUS_PUBLISHED])->all();


        $staff = User::find()
            ->innerJoin('auth_assignment aa', 'aa.user_id = user.id')->where(['aa.item_name' => UserRoles::TEACHER])->orWhere(['aa.item_name' => UserRoles::ADMINISTRATIVE_STAFF])
            ->joinWith('additional add')->all();

        return $this->render('create', [
            'model' => $form,
            'educationLevels' =>ArrayHelper::map($educationLevels, 'id', function ($educationLevel) {
                return $educationLevel->translations['en']->title;
            }),
            'staff' => ArrayHelper::map($staff, 'id', function ($stafItem) {
                return $stafItem->additional->first_name ?? '' . ' ' . $stafItem->additional->last_name ?? '';
            }),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new FacultiesForm($this->findModel($id));
        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Faculty',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Faculty updated.');

            return $this->redirect(['index']);
        }

        $educationLevels  = EducationLevels::find()->where(['as_edu_level' => StatusList::STATUS_PUBLISHED])->all();

        $staff = User::find()
            ->innerJoin('auth_assignment aa', 'aa.user_id = user.id')->where(['aa.item_name' => UserRoles::TEACHER])->orWhere(['aa.item_name' => UserRoles::ADMINISTRATIVE_STAFF])
            ->joinWith('additional add')->all();

        return $this->render('update', [
            'model' => $form,
            'educationLevels' =>ArrayHelper::map($educationLevels, 'id', function ($educationLevel) {
                return $educationLevel->translations['en']->title;
            }),
            'staff' => ArrayHelper::map($staff, 'id', function ($stafItem) {
                return $stafItem->additional->first_name ?? '' . ' ' . $stafItem->additional->last_name ?? '';
            }),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Faculty',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Faculty deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Faculties
    {
        $model = Faculties::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested faculty does not exist.');
        }

        return $model;
    }
}
