<?php

namespace frontend\controllers;

use common\components\StatusList;
use common\components\UserRoles;
use common\models\ConversationMembers;
use common\models\Conversations;
use common\models\MessageReads;
use common\models\MessageFiles;
use common\models\Messages;
use common\models\User;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/** JSON endpoints used only by the messenger view. */
class MessengerController extends MyController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
                'denyCallback' => static function () {
                    throw new ForbiddenHttpException('Please sign in again.');
                },
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'list' => ['GET'],
                    'history' => ['POST'],
                    'search' => ['POST'],
                    'private' => ['POST'],
                    'create-group' => ['POST'],
                    'add-members' => ['POST'],
                    'remove-private' => ['POST'],
                ],
            ],
        ]);
    }

    public function beforeAction($action)
    {
        Yii::$app->response->format = Response::FORMAT_JSON;
        return parent::beforeAction($action);
    }

    public function actionList(): array
    {
        $conversations = Conversations::find()->alias('c')
            ->innerJoin(['cm' => ConversationMembers::tableName()], 'cm.conversation_id = c.id')
            ->where(['cm.user_id' => Yii::$app->user->id, 'c.status' => StatusList::STATUS_ACTIVE])
            ->orderBy(['c.title' => SORT_ASC])->all();

        // Read only the latest message per chat, rather than loading every message.
        $items = [];
        foreach ($conversations as $conversation) {
            $items[] = $this->conversationData($conversation);
        }
        return ['success' => true, 'chats' => $items];
    }

    public function actionHistory(): array
    {
        $conversation = $this->memberConversation((int)Yii::$app->request->post('conversationId'));
        $before = (int)Yii::$app->request->post('beforeId', 0);
        $query = Messages::find()->where(['conversation_id' => $conversation->id]);
        if ($before > 0) {
            $query->andWhere(['<', 'id', $before]);
        }
        $messages = $query->with(['user.additional', 'files'])->orderBy(['id' => SORT_DESC])->limit(31)->all();
        $hasMore = count($messages) > 30;
        $messages = array_slice($messages, 0, 30);
        foreach ($messages as $message) {
            if ((int)$message->sender_id !== (int)Yii::$app->user->id) {
                Yii::$app->db->createCommand()->upsert(MessageReads::tableName(), [
                    'message_id' => $message->id,
                    'user_id' => Yii::$app->user->id,
                    'read_at' => date('Y-m-d H:i:s'),
                ], false)->execute();
            }
        }
        return [
            'success' => true,
            'chat' => $this->conversationData($conversation, true),
            'messages' => array_map(fn($message) => $this->messageData($message), array_reverse($messages)),
            'hasMore' => $hasMore,
            'beforeId' => $messages ? (int)end($messages)->id : null,
        ];
    }

    public function actionSearch(): array
    {
        $this->requireChatCreator();
        $key = trim((string)Yii::$app->request->post('key', ''));
        if (mb_strlen($key) < 2 || mb_strlen($key) > 100) {
            return ['success' => true, 'users' => []];
        }
        $users = User::find()->alias('u')->joinWith('additional ad')
            ->where(['u.status' => User::STATUS_ACTIVE])->andWhere(['<>', 'u.id', Yii::$app->user->id])
            ->andWhere(['or', ['like', 'ad.first_name', $key], ['like', 'ad.last_name', $key],
                ['like', new \yii\db\Expression("CONCAT(ad.first_name, ' ', ad.last_name)"), $key]])
            ->orderBy(['ad.first_name' => SORT_ASC, 'u.id' => SORT_ASC])->limit(10)->all();
        return ['success' => true, 'users' => array_map(fn($user) => $this->personData($user), $users)];
    }

    public function actionPrivate(): array
    {
        $this->requireChatCreator();
        $ids = $this->validMemberIds([Yii::$app->request->post('userId')]);
        $other = reset($ids);
        $conversation = Conversations::find()->alias('c')
            ->innerJoin(['cm' => ConversationMembers::tableName()], 'cm.conversation_id = c.id')
            ->where(['c.type' => Conversations::TYPE_PRIVATE, 'c.status' => StatusList::STATUS_ACTIVE])
            ->andWhere(['cm.user_id' => [$other, Yii::$app->user->id]])
            ->groupBy('c.id')->having('COUNT(DISTINCT cm.user_id) = 2')->one();
        if (!$conversation) {
            $user = User::findOne($other);
            $conversation = $this->createConversation(Conversations::TYPE_PRIVATE, $this->personData($user)['name'], $ids);
        }
        return ['success' => true, 'conversationId' => (int)$conversation->id];
    }

    public function actionCreateGroup(): array
    {
        $this->requireChatCreator();
        $name = trim((string)Yii::$app->request->post('name', ''));
        if ($name === '' || mb_strlen($name) > 70) {
            throw new BadRequestHttpException('Խմբի անվանումը պարտադիր է (մինչև 70 նիշ)։');
        }
        $ids = $this->validMemberIds(Yii::$app->request->post('members', []));
        $conversation = $this->createConversation(Conversations::TYPE_GROUP, $name, $ids);
        return ['success' => true, 'conversationId' => (int)$conversation->id];
    }

    public function actionAddMembers(): array
    {
        $this->requireChatCreator();
        $conversation = $this->memberConversation((int)Yii::$app->request->post('conversationId'));
        if ($conversation->type !== Conversations::TYPE_GROUP ||
            !in_array((int)Yii::$app->user->id, [(int)$conversation->created_by, (int)$conversation->moderator], true)) {
            throw new ForbiddenHttpException('Միայն խմբի պատասխանատուն կարող է ավելացնել մասնակիցներ։');
        }
        $ids = $this->validMemberIds(Yii::$app->request->post('members', []));
        Yii::$app->db->transaction(static function () use ($conversation, $ids) {
            foreach ($ids as $id) {
                Yii::$app->db->createCommand()->upsert(ConversationMembers::tableName(), [
                    'conversation_id' => $conversation->id, 'user_id' => $id,
                ], false)->execute();
            }
        });
        return ['success' => true, 'conversationId' => (int)$conversation->id];
    }

    public function actionRemovePrivate(): array
    {
        $this->requireChatCreator();
        $conversation = $this->memberConversation((int)Yii::$app->request->post('conversationId'));
        if ($conversation->type !== Conversations::TYPE_PRIVATE || (int)$conversation->created_by !== (int)Yii::$app->user->id) {
            throw new ForbiddenHttpException('Դուք չեք կարող ջնջել այս զրույցը։');
        }
        $messageIds = Messages::find()->select('id')->where(['conversation_id' => $conversation->id])->column();
        $paths = MessageFiles::find()->select('file')->where(['message_id' => $messageIds])->column();
        Yii::$app->db->transaction(static function () use ($conversation, $messageIds) {
            MessageReads::deleteAll(['message_id' => $messageIds]);
            MessageFiles::deleteAll(['message_id' => $messageIds]);
            Messages::deleteAll(['conversation_id' => $conversation->id]);
            ConversationMembers::deleteAll(['conversation_id' => $conversation->id]);
            $conversation->delete();
        });
        $directory = realpath(Yii::getAlias('@frontend/web/uploads/messages'));
        foreach ($paths as $path) {
            if (!$directory || !str_starts_with($path, '/uploads/messages/')) {
                continue;
            }
            $absolute = realpath(Yii::getAlias('@frontend/web' . $path));
            if ($absolute && str_starts_with($absolute, $directory . DIRECTORY_SEPARATOR) && is_file($absolute)) {
                if (!unlink($absolute)) {
                    Yii::warning('Could not remove messenger attachment: ' . $absolute, __METHOD__);
                }
            }
        }
        return ['success' => true];
    }

    private function memberConversation(int $id): Conversations
    {
        $conversation = Conversations::find()->alias('c')
            ->innerJoin(['cm' => ConversationMembers::tableName()], 'cm.conversation_id = c.id')
            ->where(['c.id' => $id, 'cm.user_id' => Yii::$app->user->id, 'c.status' => StatusList::STATUS_ACTIVE])->one();
        if (!$conversation) {
            throw new NotFoundHttpException('Զրույցը չի գտնվել կամ հասանելի չէ։');
        }
        return $conversation;
    }

    private function requireChatCreator(): void
    {
        if (!UserRoles::isAdministrativeStaff()) {
            throw new ForbiddenHttpException('Դուք չեք կարող ստեղծել նոր զրույց։');
        }
    }

    private function validMemberIds($values): array
    {
        if (!is_array($values) || count($values) > 100) {
            throw new BadRequestHttpException('Մասնակիցների ցանկը սխալ է։');
        }
        $ids = [];
        foreach ($values as $value) {
            if (!is_scalar($value) || !ctype_digit((string)$value) || (int)$value < 1) {
                throw new BadRequestHttpException('Մասնակիցը սխալ է։');
            }
            if ((int)$value !== (int)Yii::$app->user->id) {
                $ids[] = (int)$value;
            }
        }
        $ids = array_values(array_unique($ids));
        if (!$ids || (int)User::find()->where(['id' => $ids, 'status' => User::STATUS_ACTIVE])->count() !== count($ids)) {
            throw new BadRequestHttpException('Ընտրեք գործող օգտատերերի ցանկից։');
        }
        return $ids;
    }

    private function createConversation(string $type, string $title, array $ids): Conversations
    {
        return Yii::$app->db->transaction(static function () use ($type, $title, $ids) {
            $conversation = new Conversations();
            $conversation->type = $type;
            $conversation->title = $title;
            $conversation->status = StatusList::STATUS_ACTIVE;
            $conversation->created_by = Yii::$app->user->id;
            $conversation->moderator = Yii::$app->user->id;
            if (!$conversation->save()) {
                throw new BadRequestHttpException('Չհաջողվեց ստեղծել զրույցը։');
            }
            foreach (array_unique(array_merge($ids, [(int)Yii::$app->user->id])) as $id) {
                $member = new ConversationMembers();
                $member->conversation_id = $conversation->id;
                $member->user_id = $id;
                if (!$member->save()) {
                    throw new BadRequestHttpException('Չհաջողվեց ավելացնել մասնակիցներին։');
                }
            }
            return $conversation;
        });
    }

    private function personData(User $user): array
    {
        $additional = $user->additional;
        $name = trim(($additional->first_name ?? '') . ' ' . ($additional->last_name ?? ''));
        return ['id' => (int)$user->id, 'name' => $name ?: 'ՀՊՏՀ', 'image' => $user->image ?: null,
            'role' => UserRoles::getRoleTitle($user->id)];
    }

    private function messageData(Messages $message): array
    {
        return [
            'id' => (int)$message->id, 'conversationId' => (int)$message->conversation_id,
            'senderId' => (int)$message->sender_id, 'user' => $this->personData($message->user),
            'text' => (string)$message->message, 'createdAt' => $message->created_at,
            'files' => array_map(static fn($file) => ['name' => $file->name, 'url' => $file->file], $message->files),
        ];
    }

    private function conversationData(Conversations $conversation, bool $detail = false): array
    {
        $memberIds = ConversationMembers::find()->select('user_id')->where(['conversation_id' => $conversation->id])->column();
        $users = User::find()->where(['id' => $memberIds])->with('additional')->all();
        $people = array_map(fn($user) => $this->personData($user), $users);
        $name = $conversation->title;
        $image = null;
        if ($conversation->type === Conversations::TYPE_PRIVATE) {
            foreach ($people as $person) {
                if ($person['id'] !== (int)Yii::$app->user->id) {
                    $name = $person['name'];
                    $image = $person['image'];
                    break;
                }
            }
        }
        $last = Messages::find()->where(['conversation_id' => $conversation->id])->orderBy(['id' => SORT_DESC])->one();
        $unread = Messages::find()->alias('m')
            ->leftJoin(['mr' => MessageReads::tableName()], 'mr.message_id = m.id AND mr.user_id = :reader', [':reader' => Yii::$app->user->id])
            ->where(['m.conversation_id' => $conversation->id, 'mr.message_id' => null])
            ->andWhere(['<>', 'm.sender_id', Yii::$app->user->id])->count();
        $result = ['id' => (int)$conversation->id, 'type' => $conversation->type, 'name' => $name, 'image' => $image,
            'members' => $people, 'unread' => (int)$unread,
            'lastMessage' => $last ? ['text' => $last->message, 'senderId' => (int)$last->sender_id, 'createdAt' => $last->created_at] : null,
            'canRemovePrivate' => UserRoles::isAdministrativeStaff() && $conversation->type === Conversations::TYPE_PRIVATE && (int)$conversation->created_by === (int)Yii::$app->user->id,
            'canAddMembers' => UserRoles::isAdministrativeStaff() && $conversation->type === Conversations::TYPE_GROUP &&
                in_array((int)Yii::$app->user->id, [(int)$conversation->created_by, (int)$conversation->moderator], true)];
        if ($detail) {
            $result['createdAt'] = $conversation->created_at;
        }
        return $result;
    }
}
