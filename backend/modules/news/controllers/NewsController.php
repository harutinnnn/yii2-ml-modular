<?php

namespace backend\modules\news\controllers;

use backend\modules\news\models\NewsForm;
use backend\modules\news\models\NewsMediaFilesSearch;
use backend\modules\news\models\NewsSearch;
use common\components\EntityTypes;
use common\models\ActionLogs;
use common\models\News;
use common\models\NewsCategories;
use common\models\NewsMediaFiles;
use common\models\NewsTags;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class NewsController extends Controller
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
        $searchModel = new NewsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'categories' => ArrayHelper::map(NewsCategories::find()->all(), 'id', function ($category) {
                return $category->translations['en']->title;
            })
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new NewsForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'News',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'News created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $form,
            'categories' => ArrayHelper::map(NewsCategories::find()->all(), 'id', function ($category) {
                return $category->translations['en']->title;
            }),
            'tags' => ArrayHelper::map(NewsTags::find()->all(), 'id', function ($tag) {
                return $tag->translations['en']->title;
            }),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new NewsForm($this->findModel($id));

        $changedValues = $form->attributes;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'News',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'News updated.');

            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $form,
            'categories' => ArrayHelper::map(NewsCategories::find()->all(), 'id', function ($category) {
                return $category->translations['en']->title;
            }),
            'tags' => ArrayHelper::map(NewsTags::find()->all(), 'id', function ($tag) {
                return $tag->translations['en']->title;
            }),
        ]);
    }

    public function actionDelete(int $id): Response
    {

        $form = $this->findModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'News',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'News deleted.');

        return $this->redirect(['index']);
    }

    public function actionUploadImage(): array
    {
        Yii::$app->response->format = Response::FORMAT_JSON;

        $file = UploadedFile::getInstanceByName('image');
        if ($file === null) {
            return [
                'success' => 0,
                'message' => 'Image file is required.',
            ];
        }

        $allowedExtensions = ['png', 'jpg', 'jpeg', 'gif', 'webp'];
        if (!in_array(strtolower((string)$file->extension), $allowedExtensions, true)) {
            return [
                'success' => 0,
                'message' => 'Unsupported image format.',
            ];
        }

        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/news/editorjs';
        FileHelper::createDirectory($basePath);

        $fileName = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $filePath = $basePath . '/' . $fileName;

        if (!$file->saveAs($filePath)) {
            return [
                'success' => 0,
                'message' => 'Failed to save uploaded image.',
            ];
        }

        return [
            'success' => 1,
            'file' => [
                'url' => '/uploads/news/editorjs/' . $fileName,
            ],
        ];
    }

    protected function findModel(int $id): News
    {
        $model = News::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested News does not exist.');
        }

        return $model;
    }

    protected function findMediaModel(int $id): NewsMediaFiles
    {
        $model = NewsMediaFiles::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested News does not exist.');
        }

        return $model;
    }

    public function actionMedia($newsId): string
    {

        $news = News::findOne($newsId);
        if (!$news) {
            $this->redirect('/admin/news/news');
        }

        $searchModel = new NewsMediaFilesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, null, $newsId);

        return $this->render('media', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'newsId' => $newsId
        ]);
    }

    public function actionCreateMedia($newsId): string|Response
    {
        $news = News::findOne($newsId);
        if (!$news) {
            $this->redirect('/admin/news/news');
        }

        $form = new NewsMediaFiles();
        $form->news_id = $newsId;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'News',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'News created.');

            return $this->redirect(['media', 'newsId' => $newsId]);
        }


        return $this->render('create-media', [
            'model' => $form,
        ]);
    }

    public function actionUpdateMedia($id, $newsId): string|Response
    {

        $news = NewsMediaFiles::findOne($id);
        if (!$news) {
            $this->redirect('/admin/news/news');
        }

        $form = NewsMediaFiles::findOne($id);

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'NewsMediaFiles',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'News created.');

            return $this->redirect(['media', 'newsId' => $newsId]);
        }


        return $this->render('update-media', [
            'model' => $form,
        ]);
    }

    public function actionDeleteMedia(int $id, $newsId): Response
    {
        $form = $this->findMediaModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'NewsMediaFiles',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'News deleted.');

        return $this->redirect(['media', 'newsId' => $newsIdnewsId]);
    }

}
