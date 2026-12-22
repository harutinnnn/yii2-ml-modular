<?php

namespace backend\modules\news\controllers;

use backend\modules\news\models\EventMediaFilesSearch;
use backend\modules\news\models\EventMemberRegistrationsSearch;
use backend\modules\news\models\EventRegistrationsSearch;
use backend\modules\news\models\EventsForm;
use backend\modules\news\models\EventsSearch;
use common\components\EntityTypes;
use common\components\I18n;
use common\models\ActionLogs;
use common\models\EventFormSchema;
use common\models\EventMediaFiles;
use common\models\EventMemberRegistrations;
use common\models\EventRegistrations;
use common\models\Events;
use frontend\models\EventUserRegistration;
use Yii;
use yii\helpers\FileHelper;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class EventsController extends Controller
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
        $searchModel = new EventsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider
        ]);
    }

    public function actionCreate(): string|Response
    {
        $form = new EventsForm();

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Event',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Events created.');

            return $this->redirect(['index']);
        }

        return $this->render('create', [
            'model' => $form,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $form = new EventsForm($this->findModel($id));

        $changedValues = $form->attributes;


        if ($form->load(Yii::$app->request->post()) && $form->save(false)) {

            $isChangeEventData = false;
            $changedEventData = '';

            if ($changedValues['date'] != $form->date) {
                $isChangeEventData = true;
            }

            if ($changedValues['time'] != $form->time) {
                $isChangeEventData = true;
            }

            if ($isChangeEventData) {

                $eventApplicants = EventMemberRegistrations::find()->where(['event_id' => $id])->all();

                foreach ($eventApplicants as $eventApplicant) {
                    (new \frontend\models\EventUserRegistration)->EventDataChangedRequest($eventApplicant);
                }
            }


            ActionLogs::log(
                ActionLogs::ACTION_UPDATE,
                'Event',
                EntityTypes::ADMIN,
                $form->id,
                $changedValues,
                $form->attributes,
            );


            Yii::$app->session->setFlash('success', 'Events updated.');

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
            'Event',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        //TODO send each event applicant event cancellation

        Yii::$app->session->setFlash('success', 'Events deleted.');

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

        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/events/editorjs';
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
                'url' => '/uploads/events/editorjs/' . $fileName,
            ],
        ];
    }

    protected function findModel(int $id): Events
    {
        $model = Events::find()->with('translations')->where(['id' => $id])->one();

        if ($model === null) {
            throw new NotFoundHttpException('The requested Events does not exist.');
        }

        return $model;
    }

    protected function findMediaModel(int $id): EventMediaFiles
    {
        $model = EventMediaFiles::findOne($id);

        if ($model === null) {
            throw new NotFoundHttpException('The requested Events does not exist.');
        }

        return $model;
    }

    /**
     * @param $id
     * @return string
     */
    public function actionApplicants($id): string
    {

        $searchModel = new EventRegistrationsSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, $id);

        return $this->render('applicants', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'event' => Events::findOne($id),
            'id' => $id
        ]);
    }


    /**
     * @param $id
     * @param $event_id
     * @return string|Response
     * @throws \yii\db\Exception
     */
    public function actionUpdate_applicant($id, $event_id)
    {

        $model = EventRegistrations::findOne([
            'event_id' => $event_id, 'id' => $id]);

        $oldStatus = $model->status;

        if ($model->load(Yii::$app->request->post()) && $model->save()) {

            Yii::$app->session->setFlash('success', 'Events updated.');

            if ($oldStatus != $model->status && $model->status == EventRegistrations::STATUS_ACCEPTED) {
                (new \frontend\models\EventUserRegistration)->sendAcceptEventRequest($model);
            }


            return $this->redirect(['applicants', 'id' => $event_id]);
        }

        return $this->render('update_applicant', [
            'model' => $model,
            'applicantFormData' => $model->eventRegitrationFormDatas
        ]);
    }

    /**
     * @param $id
     * @param $event_id
     * @return Response
     * @throws \Throwable
     * @throws \yii\db\StaleObjectException
     */
    public function actionDelete_applicant($id, $event_id)
    {

        $model = EventRegistrations::findOne([
            'event_id' => $event_id, 'id' => $id]);

        Yii::$app->session->setFlash('success', 'Events applicant deleted.');

        (new \frontend\models\EventUserRegistration)->sendDeleteEventRequest($model);


        $model->delete();
        return $this->redirect(['applicants', 'id' => $event_id]);
    }

    public function actionMedia($eventId): string
    {

        $event = Events::findOne($eventId);
        if (!$event) {
            $this->redirect('/admin/news/events');
        }

        $searchModel = new EventMediaFilesSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, null, $eventId);

        return $this->render('media', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'eventId' => $eventId
        ]);
    }

    public function actionCreateMedia($eventId): string|Response
    {
        $event = Events::findOne($eventId);
        if (!$event) {
            $this->redirect('/admin/news/events');
        }

        $form = new EventMediaFiles();
        $form->event_id = $eventId;

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'Event',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Events created.');

            return $this->redirect(['media', 'eventId' => $eventId]);
        }


        return $this->render('create-media', [
            'model' => $form,
        ]);
    }

    public function actionUpdateMedia($id, $eventId): string|Response
    {

        $event = EventMediaFiles::findOne($id);
        if (!$event) {
            $this->redirect('/admin/news/events');
        }

        $form = EventMediaFiles::findOne($id);

        if ($form->load(Yii::$app->request->post()) && $form->save()) {

            ActionLogs::log(
                ActionLogs::ACTION_CREATE,
                'EventMediaFiles',
                EntityTypes::ADMIN,
                $form->id,
                [],
                $form->attributes,
            );

            Yii::$app->session->setFlash('success', 'Events created.');

            return $this->redirect(['media', 'eventId' => $eventId]);
        }


        return $this->render('update-media', [
            'model' => $form,
        ]);
    }

    public function actionDeleteMedia(int $id, $eventId): Response
    {
        $form = $this->findMediaModel($id);

        ActionLogs::log(
            ActionLogs::ACTION_DELETE,
            'EventMediaFiles',
            EntityTypes::ADMIN,
            $form->id,
            [],
            $form->attributes,
        );

        $form->delete();

        Yii::$app->session->setFlash('success', 'Events deleted.');

        return $this->redirect(['media', 'eventId' => $eventId]);
    }

    public function actionFormBuilder($id)
    {
        $event = Events::findOne($id);

        if (!$event) {
            throw new NotFoundHttpException('Event not found.');
        }


        $fields = Json::decode(
            $event->registration_fields ?: '[]'
        );

        $error = null;

        if (Yii::$app->request->isPost) {
            try {
                $fields = EventFormSchema::fromJson(
                    Yii::$app->request->post('fields_json')
                );

                $event->registration_fields = Json::encode(
                    $fields
                );

                if (!$event->save(false, ['registration_fields'])) {
                    throw new ServerErrorHttpException(
                        'Could not save form.'
                    );
                }

                Yii::$app->session->setFlash(
                    'success',
                    'Registration form saved.'
                );

                return $this->redirect([
                    'form-builder',
                    'id' => $event->id,
                ]);

            } catch (
            \InvalidArgumentException|
            \yii\base\InvalidConfigException $e
            ) {
                $error = $e->getMessage();
            }
        }

        return $this->render('form-fuilder', [
            'event' => $event,
            'fields' => $fields,
            'error' => $error,
        ]);
    }
}
