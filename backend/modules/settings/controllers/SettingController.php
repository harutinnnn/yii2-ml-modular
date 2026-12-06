<?php

namespace backend\modules\settings\controllers;

use backend\modules\settings\models\SettingSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\Setting;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SettingController extends Controller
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
        $searchModel = new SettingSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    public function actionCreate(): string|Response
    {
        $model = new Setting();
        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Setting',
                EntityTypes::ADMIN,
                $model->id,
                [],
                $model->attributes,
            );

            Yii::$app->session->setFlash('success', 'Setting created.');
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
                'Setting',
                EntityTypes::ADMIN,
                $model->id,
                $changedValues,
                $model->attributes,
            );

            Yii::$app->session->setFlash('success', 'Setting updated.');
            return $this->redirect(['index']);
        }

        return $this->render('update', compact('model'));
    }

    public function actionDelete(int $id): Response
    {
        throw new NotFoundHttpException('The requested setting does not exist.');
        die;

        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Setting',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Setting deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Setting
    {
        $model = Setting::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('The requested setting does not exist.');
        }

        return $model;
    }
}
