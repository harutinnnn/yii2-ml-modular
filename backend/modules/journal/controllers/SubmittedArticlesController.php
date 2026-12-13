<?php

namespace backend\modules\journal\controllers;

use backend\modules\journal\models\JournalContactSubmitionsSearch;
use common\models\Journal;
use common\models\JournalContactSubmitions;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * SubmittedArticlesController implements the CRUD actions for JournalContactSubmitions model.
 */
class SubmittedArticlesController extends Controller
{
    /**
     * @inheritDoc
     */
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

    /**
     * Lists all JournalContactSubmitionsSearch models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new JournalContactSubmitionsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,

        ]);
    }



    /**
     * Updates an existing JournalSections model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['index']);
        }

        $journals = Journal::find()->all();
        $journalsMap = [];
        foreach ($journals as $journal) {
            $journalsMap[$journal->id] = $journal->getDisplayTitle();
        }

        return $this->render('update', [
            'model' => $model,
            'journals' => $journalsMap
        ]);
    }

    /**
     * Deletes an existing JournalSections model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the JournalSections model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return JournalContactSubmitions the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {

        $model = JournalContactSubmitions::find()->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested chair does not exist.');
        }
        return $model;
    }
}
