<?php

namespace backend\modules\language\controllers;

use backend\modules\language\models\LanguageSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\Language;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LanguageController extends Controller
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
        $searchModel = new LanguageSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $model = new Language();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Language',
                EntityTypes::ADMIN,
                $model->id,
                [],
                $model->attributes,
            );
            Yii::$app->session->setFlash('success', 'Language created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);
        $changedValues = $model->attributes;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {


            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Language',
                EntityTypes::ADMIN,
                $model->id,
                $changedValues,
                $model->attributes,
            );

            Yii::$app->session->setFlash('success', 'Language updated.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Language',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Language deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Language
    {
        $model = Language::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested language does not exist.');
        }

        return $model;
    }
}
