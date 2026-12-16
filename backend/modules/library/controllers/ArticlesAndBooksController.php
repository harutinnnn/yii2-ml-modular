<?php

namespace backend\modules\library\controllers;

use backend\modules\library\models\ArticlesAndBooksSearch;
use common\components\EntityTypes;
use common\components\StatusList;
use common\models\ActionLogs;
use common\models\ArticlesAndBooksRequests;
use common\models\EventMemberRegistrations;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ArticlesAndBooksController extends Controller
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
        $searchModel = new ArticlesAndBooksSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new ArticlesAndBooksRequests();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'ArticlesAndBooksRequests',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education Level created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $form,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = $this->findModel($id);

        $changedValues = $form->attributes;

        $oldStatus = $form->status;
        if ($form->load(Yii::$app->request->post()) && $form->save()) {


            if ($oldStatus != $form->status && $form->status == StatusList::STATUS_REJECTED) {

                (new ArticlesAndBooksRequests)->sendRejectScienceBookArticle($form);

            } else if ($oldStatus != $form->status && $form->status == StatusList::STATUS_PUBLISHED) {

                (new ArticlesAndBooksRequests)->sendPublishScienceBookArticle($form);
            }

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'ArticlesAndBooksRequests',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education Level updated.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $form,
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'ArticlesAndBooksRequests',
            EntityTypes::ADMIN,
            $model->id,
            [],
            $model->attributes,
        );

        (new ArticlesAndBooksRequests)->sendDeleteScienceBookArticle($model);

        $model->delete();

        Yii::$app->session->setFlash('success', 'Education Level deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): ArticlesAndBooksRequests
    {
        $model = ArticlesAndBooksRequests::find()->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested Education Level does not exist.');
        }

        return $model;
    }
}
