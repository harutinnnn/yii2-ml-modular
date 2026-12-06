<?php

namespace backend\modules\user\controllers;

use backend\modules\user\models\AdminUser;
use common\components\EntityTypes;
use common\components\UserRoles;
use backend\modules\user\models\AdminUserSearch;
use common\models\ActionLogs;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * AdminController implements the CRUD actions for User model.
 */
class AdminController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'roles' => [UserRoles::ADMIN, UserRoles::SUPER_ADMIN],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new AdminUserSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new AdminUser();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $model->save()) {


                ActionLogs::log(
                    ActionLogs::ACTION_CREATE,
                    'AdminUser',
                    EntityTypes::ADMIN,
                    $model->id,
                    [],
                    $model->attributes,
                );


                $auth = Yii::$app->authManager;

                $role = $auth->getRole(UserRoles::ADMIN);
                $auth->assign($role, $model->id);

                $model->sendEmail($model);

                ActionLogs::log(
                    ActionLogs::ACTION_CREATE,
                    'AdminUser',
                    EntityTypes::ADMIN,
                    $model->id,
                    [],
                    $model->attributes,
                );

                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing AdminUser model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $changedValues = $model->attributes;

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'AdminUser',
                EntityTypes::ADMIN,
                $model->id,
                $changedValues,
                $model->attributes,
            );

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing AdminUser model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'AdminUser',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the AdminUser model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id
     * @return AdminUser the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AdminUser::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
