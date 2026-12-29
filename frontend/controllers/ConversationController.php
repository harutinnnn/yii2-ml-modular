<?php

namespace frontend\controllers;

use common\components\I18n;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\ConversationMembers;
use common\models\Conversations;
use common\models\MessageReads;
use common\models\Messages;
use common\models\TranslationModel;
use common\models\User;
use common\models\UserAdditionalData;
use frontend\models\ConversationForm;
use frontend\models\StudentLoginForm;
use stdClass;
use Yii;
use yii\db\Expression;
use yii\web\UploadedFile;

/**
 * Site controller
 */
class ConversationController extends MyController
{


    public function actionCommunications()
    {

        $userType = Yii::$app->session->get('userType');
        if ($userType == UserRoles::ADMINISTRATIVE_STAFF) {
            $this->layout = 'teacher';

        } else {
            $this->layout = 'student';

        }

        if (Yii::$app->user->isGuest) {
            return $this->redirect(['/site/login']);
        }

        $conversationId = Yii::$app->request->get('conversationId');


        $currentConversation = Conversations::find()
            ->innerJoin('conversation_members cm', 'cm.conversation_id = conversations.id')
            ->where(['conversations.id' => intval($conversationId), 'cm.user_id' => Yii::$app->user->id])
            ->one();


        if ($conversationId && empty($currentConversation)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/lecturer/communications');
        }


        $messages = [];


        if (isset($currentConversation->id)) {
            $messages = Messages::find()->where(['conversation_id' => $currentConversation->id])->limit(15)->orderBy(['created_at' => SORT_DESC])->all();
        }

        $conversations = Conversations::find()
            ->innerJoin('conversation_members cm', 'cm.user_id = ' . Yii::$app->user->id . ' AND cm.conversation_id = conversations.id')
            ->where(['status' => StatusList::STATUS_ACTIVE])
            ->orderBy(['title' => SORT_ASC])
            ->all();


//        return $this->render('communications',
        return $this->render('//conversation/communications',
            [
                'conversations' => $conversations,
                'conversationId' => $conversationId ?? 0,
                'currentConversation' => $currentConversation,
                'messages' => array_reverse($messages)
            ]
        );

    }

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionSendMessage()
    {

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $obj = new stdClass();
        $obj->success = true;
        $obj->message = "";
        $obj->messageObj = null;
        $obj->errors = [];


        $conversationForm = new ConversationForm();

        if ($conversationForm->load(Yii::$app->request->post())) {


            $checkConversation = Conversations::find()
                ->innerJoin('conversation_members cm', 'cm.conversation_id = conversations.id')
                ->where(['conversations.id' => $conversationForm->conversationId, 'cm.user_id' => Yii::$app->user->id])
                ->one();

            if (!empty($checkConversation)) {

                $conversationForm->files = UploadedFile::getInstances(
                    $conversationForm,
                    'files'
                );

                if ($conversationForm->validate()) {

                    $uploadedFiles = [];

                    foreach ($conversationForm->files as $file) {
                        $fileName = Yii::$app->security->generateRandomString(32)
                            . '.' . strtolower($file->extension);

                        $datePath = date('Y_m_d');
                        $path = Yii::getAlias('@frontend/web/uploads/messages/' . $datePath . '/');
                        if (!is_dir($path)) {
                            mkdir($path, 0777, true);
                        }

                        if ($file->saveAs($path . $fileName)) {

                            $uploadedFiles[] = [
                                'name' => $file->name,
                                'url' => '/uploads/messages/' . $datePath . '/' . $fileName,
                                'type' => $file->extension,
                            ];
                        }
                    }

                    if ($message = $conversationForm->save($uploadedFiles)) {

                        $obj->messageObj = $message;
                    } else {

                        $obj->success = false;
                        $obj->message = I18n::translate('some_thing_get_wrong');
                    }
                } else {
                    $obj->errors = $conversationForm->errors;
                    $obj->success = false;
                }
            } else {
                $obj->success = false;
                $obj->message = I18n::translate('conversation_permission_denied');
            }

        } else {

            $obj->errors = $conversationForm->errors;
            $obj->success = false;
        }


        return $obj;

    }


    public function actionRemoveMessage()
    {

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $obj = new stdClass();
        $obj->success = true;
        $obj->message = "";


        if (Yii::$app->request->isAjax && Yii::$app->request->post('messageId')) {

            $message = Messages::find()->where(
                [
                    'id' => Yii::$app->request->post('messageId'),
                    'sender_id' => Yii::$app->user->id
                ]
            )->one();


            if ($message) {

                if ($message->files) {
                    foreach ($message->files as $file) {
                        if (is_file(Yii::getAlias('@frontend/web' . $file->file))) {
                            unlink(Yii::getAlias('@frontend/web' . $file->file));
                        }
                    }
                }

                $message->delete();
            } else {
                $obj->success = false;
                $obj->message = I18n::translate('some_thing_get_wrong');
            }

        } else {
            $obj->success = false;
            $obj->message = I18n::translate('some_thing_get_wrong');
        }


        return $obj;

    }


    public function actionFindUser()
    {

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $obj = new stdClass();
        $obj->success = true;
        $obj->message = "";
        $obj->messageObj = null;
        $obj->errors = [];
        $obj->users = [];

        if (!UserRoles::isAdministrativeStaff()) {
            $obj->success = false;
            return $obj;
        }

        $key = Yii::$app->request->post('key');

        if ($key) {

            try {


                $roles = [UserRoles::STUDENT, UserRoles::TEACHER, UserRoles::ADMIN];

                $users = User::find()
                    ->innerJoin(UserAdditionalData::tableName() . ' ad', 'user.id = ad.user_id')
                    ->innerJoin('auth_assignment aa', 'aa.user_id = user.id')
                    ->andWhere(['aa.item_name' => $roles])
                    ->where([
                        'or',
                        ['like', 'ad.first_name', $key],
                        ['like', 'ad.last_name', $key],
                        ['like', new Expression("CONCAT(ad.first_name, ' ', ad.last_name)"), $key],
                    ])->andWhere([
                        'status' => StatusList::STATUS_ACTIVE,
                    ])->andWhere([
                        '<>', 'user.id', Yii::$app->user->id
                    ])
                    ->limit(10)
                    ->all();


                foreach ($users as $user) {

                    $faculty = $user->additional->facultyData;
                    $chair = $user->additional->chairData;

                    $obj->users[] = [
                        'name' => $user->additional->first_name . ' ' . $user->additional->last_name,
                        'id' => $user->id,
                        'faculty' => TranslationModel::getTranslation($faculty, Yii::$app->globalData->lang),
                        'chair' => TranslationModel::getTranslation($chair, Yii::$app->globalData->lang),
                    ];

                }


            } catch (\Exception $e) {
                $obj->success = false;
            }
        }
        return $obj;
    }


    public function actionFindAndCreatePrivateChat()
    {

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $obj = new stdClass();
        $obj->success = true;
        $obj->message = "";
        $obj->messageObj = null;
        $obj->errors = [];

        if (!UserRoles::isAdministrativeStaff()) {
            $obj->success = false;
            return $obj;
        }

        $userId = Yii::$app->request->post('userId');

        $user = User::findOne($userId);
        $creatorUser = User::findOne(Yii::$app->user->id);

        if ($user) {

            try {


                $conversation = Conversations::find()
                    ->alias('c')
                    ->innerJoin(
                        ConversationMembers::tableName() . ' cm',
                        'cm.conversation_id = c.id'
                    )
                    ->where([
                        'c.type' => Conversations::TYPE_PRIVATE,
                    ])
                    ->andWhere([
                        'cm.user_id' => [$userId, Yii::$app->user->id],
                    ])
                    ->groupBy('c.id')
                    ->having('COUNT(DISTINCT cm.user_id) = 2')
                    ->one();

                if (empty($conversation)) {

                    $transaction = Yii::$app->db->beginTransaction();


                    try {


                        $roleName = UserRoles::getRoleTitle($userId);


                        $conversation = new Conversations();
                        $conversation->status = StatusList::STATUS_ACTIVE;
                        $conversation->moderator = Yii::$app->user->id;
                        $conversation->created_by = Yii::$app->user->id;
                        $conversation->type = Conversations::TYPE_PRIVATE;
                        $conversation->title =
                            $user->additional->first_name . ' ' . $user->additional->last_name . ' - ' . $roleName;

                        if ($conversation->save()) {

                            $conversationMembers1 = new ConversationMembers();
                            $conversationMembers1->conversation_id = $conversation->id;
                            $conversationMembers1->user_id = $creatorUser->id;


                            $conversationMembers2 = new ConversationMembers();
                            $conversationMembers2->conversation_id = $conversation->id;
                            $conversationMembers2->user_id = $userId;


                            if ($conversationMembers1->save() && $conversationMembers2->save()) {

                                $transaction->commit();

                            } else {
                                $obj->errors = $conversationMembers1->errors + $conversationMembers2->errors;
                                $obj->success = false;
                            }


                        } else {
                            $obj->errors = $conversation->errors;
                            $transaction->rollBack();
                            $obj->success = false;
                        }

                    } catch (\Exception $e) {
                        $obj->errors = $e->getMessage();
                        $transaction->rollBack();
                        $obj->success = false;
                    }
                }


            } catch (\Exception $e) {
                $obj->success = false;
            }
        } else {
            $obj->success = false;
        }

        return $obj;
    }

    public function actionGetConversations($conversationId)
    {
        $messages = [];
        $messagesReads = [];

        $currentConversation = Conversations::find()
            ->innerJoin('conversation_members cm', 'cm.conversation_id = conversations.id')
            ->where(['conversations.id' => intval($conversationId), 'cm.user_id' => Yii::$app->user->id])
            ->one();

        if (isset($conversationId)) {

            $messages = Messages::find()
                ->where(['conversation_id' => $currentConversation->id])
                ->limit(15)
                ->orderBy(['created_at' => SORT_DESC])
                ->all();

            foreach ($messages as $message) {

                if ($message->sender_id != Yii::$app->user->id) {

                    $messagesReads[$message->id] = $message->messageReads ?? false;

                    if (!$messagesReads[$message->id]) {

                        $message_reads = new MessageReads();
                        $message_reads->message_id = $message->id;
                        $message_reads->user_id = $conversationId;
                        $message_reads->save(false);
                    }
                }
            }
        }

        return $this->renderPartial('//conversation/partial/messages', [
            'messages' => array_reverse($messages),
            'currentConversation' => $currentConversation,
            'conversationId' => $conversationId,
            'messagesReads' => $messagesReads
        ]);
    }

    public function actionRemoveConversation($conversationId)
    {
        if (!UserRoles::isAdministrativeStaff()) {
            throw new \yii\web\ForbiddenHttpException('Դուք չեք կարող ջնջել այս զրույցը։');
        }

        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $obj = new stdClass();
        $obj->success = true;
        $obj->message = "";
        $obj->messageObj = null;
        $obj->errors = [];


        try {

            $currentConversation = Conversations::find()
                ->where(['id' => intval($conversationId), 'created_by' => Yii::$app->user->id])
                ->one();

            $messages = Messages::find()->where(
                [
                    'conversation_id' => intval($conversationId)
                ]
            )->all();

            if ($messages) {

                foreach ($messages as $message) {
                    if ($message->files) {
                        foreach ($message->files as $file) {
                            if (is_file(Yii::getAlias('@frontend/web' . $file->file))) {
                                unlink(Yii::getAlias('@frontend/web' . $file->file));
                            }
                        }
                    }
                }

                $message->delete();
            }

            $currentConversation->delete();

        } catch (\Exception $e) {

        }
        return $currentConversation;
    }


    public function actionGetUserConversations()
    {

        $conversations = Conversations::find()
            ->innerJoin('conversation_members cm', 'cm.user_id = ' . Yii::$app->user->id . ' AND cm.conversation_id = conversations.id')
            ->where(['status' => StatusList::STATUS_ACTIVE])
            ->orderBy(['title' => SORT_ASC])
            ->all();

        return $this->renderPartial('partial/conversations',
            [
                'conversations' => $conversations ?? [],
            ]
        );

    }

}
