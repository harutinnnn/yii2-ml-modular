<?php

namespace backend\modules\section\controllers;

use backend\modules\section\models\SectionSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\Section;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SectionController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [[
                    'allow' => true,
                    'roles' => ['admin'],
                ]],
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
        $searchModel = new SectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionCreate(): string|Response
    {
        $model = new Section();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Section',
                EntityTypes::ADMIN,
                $model->id,
                [],
                $model->attributes,
            );
            Yii::$app->session->setFlash('success', 'Section created.');
            return $this->redirect(['index']);
        }

        return $this->render('create', compact('model'));
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id);

        $changedValues = $model->attributes;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Section',
                EntityTypes::ADMIN,
                $model->id,
                $changedValues,
                $model->attributes,
            );

            Yii::$app->session->setFlash('success', 'Section updated.');
            return $this->redirect(['index']);
        }

        return $this->render('update', compact('model'));
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Section',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Section deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Section
    {
        $model = Section::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('The requested section does not exist.');
        }

        return $model;
    }
}
