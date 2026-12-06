<?php
namespace backend\modules\library\controllers;

use backend\modules\library\models\OnlineResourcesForm;
use backend\modules\library\models\OnlineResourcesSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\OnlineResources;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class OnlineResourcesController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['teacher','admin'],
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
        $searchModel = new OnlineResourcesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new OnlineResourcesForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'OnlineResources',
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
        $form = new OnlineResourcesForm($this->findModel($id));

        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'OnlineResources',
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

        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'OnlineResources',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Education Level deleted.');

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): OnlineResources
    {
        $model = OnlineResources::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested Education Level does not exist.');
        }

        return $model;
    }
}
