<?php

namespace backend\modules\documents\controllers;

use backend\modules\documents\models\ReportsForm;
use backend\modules\documents\models\ReportsSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\DocumentCategories;
use common\models\Statute;
use common\models\TranslationModel;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ReportsController extends Controller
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
        $searchModel = new ReportsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);


        $parents = Statute::find()->where([
            'type' => Statute::TYPE_REPORTS,
            'p_id' => null
        ])->all();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'categories' => ArrayHelper::map(DocumentCategories::find()->all(), 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
            'parent_list' =>  ArrayHelper::map($parents, 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new ReportsForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Reports',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education Level created.');

            return $this->redirect(['index']);
        }


        $parents = Statute::find()->where([
            'type' => Statute::TYPE_REPORTS,
            'p_id' => null
        ])->all();

        return $this->render('create', [
            'model' => $form,
            'categories' => ArrayHelper::map(DocumentCategories::find()->all(), 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
            'parent_list' =>  ArrayHelper::map($parents, 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new ReportsForm($this->findModel($id));

        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Reports',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Education Level updated.');

            return $this->redirect(['index']);
        }



        $parents = Statute::find()->where([
            'type' => Statute::TYPE_REPORTS,
            'p_id' => null
        ])->all();

        return $this->render('update', [
            'model' => $form,
            'categories' => ArrayHelper::map(DocumentCategories::find()->all(), 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
            'parent_list' =>  ArrayHelper::map($parents, 'id', function ($model) {
                return TranslationModel::getTranslation($model, 'en');
            }),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'Reports',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Education Level deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): Statute
    {
        $model = Statute::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested Education Level does not exist.');
        }

        return $model;
    }
}
