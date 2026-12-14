<?php

namespace frontend\modules\api\controllers;

use Yii;
use frontend\modules\api\OpenApi;
use yii\web\Response;

class DocsController extends \yii\web\Controller
{
    public function behaviors()
    {
        return ['verbs' => ['class' => \yii\filters\VerbFilter::class, 'actions' => ['index' => ['GET'], 'spec' => ['GET'], 'csrf' => ['GET']]]];
    }

    public function actionSpec()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return OpenApi::build();
    }

    public function actionCsrf()
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        Yii::$app->response->headers->set('Cache-Control', 'no-store');
        return ['csrfParam' => Yii::$app->request->csrfParam, 'csrfToken' => Yii::$app->request->getCsrfToken()];
    }

    public function actionIndex()
    {
        Yii::$app->response->format = Response::FORMAT_HTML;
        return $this->renderPartial('index');
    }
}
