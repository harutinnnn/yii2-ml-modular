<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "action_logs".
 *
 * @property int $id
 * @property int $user_id
 * @property string $user_type
 * @property string|null $action
 * @property string|null $entity_type
 * @property int|null $entity_id
 * @property string|null $description
 * @property string|null $old_values
 * @property string|null $new_values
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $request_method
 * @property string|null $request_url
 * @property string $created_at
 *
 * @property User $user
 */
class ActionLogs extends \yii\db\ActiveRecord
{


    public const ACTION_CREATE = 'CREATE';
    public const ACTION_UPDATE = 'UPDATE';
    public const ACTION_DELETE = 'DELETE';
    public const ACTION_LOGIN = 'LOGIN';
    public const ACTION_LOGOUT = 'LOGOUT';
    public const ACTION_STATUS_CHANGE = 'STATUS_CHANGE';

    public const ACTION_REJECTED = 'REJECTED';


    public static function getActions(): array
    {
        return [
            self::ACTION_CREATE => Yii::t('app', 'Create'),
            self::ACTION_UPDATE => Yii::t('app', 'Update'),
            self::ACTION_DELETE => Yii::t('app', 'Delete'),
            self::ACTION_LOGIN => Yii::t('app', 'Login'),
            self::ACTION_LOGOUT => Yii::t('app', 'Logout'),
            self::ACTION_STATUS_CHANGE => Yii::t('app', 'Status change'),
        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'action_logs';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['action', 'user_type', 'entity_type', 'entity_id', 'description', 'old_values', 'new_values', 'ip_address', 'user_agent', 'request_method', 'request_url'], 'default', 'value' => null],
            [['user_id'], 'default', 'value' => 0],
            [['user_id', 'entity_id'], 'integer'],
            [['old_values', 'new_values', 'created_at'], 'safe'],
            [['action', 'entity_type', 'description', 'user_type'], 'string', 'max' => 255],
            [['ip_address'], 'string', 'max' => 45],
            [['user_agent'], 'string', 'max' => 500],
            [['request_method'], 'string', 'max' => 10],
            [['request_url'], 'string', 'max' => 1000],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'user_id' => \Yii::t('app', 'User ID'),
            'action' => \Yii::t('app', 'Action'),
            'entity_type' => \Yii::t('app', 'Entity Type'),
            'user_type' => \Yii::t('app', 'User Type'),
            'entity_id' => \Yii::t('app', 'Entity ID'),
            'description' => \Yii::t('app', 'Description'),
            'old_values' => \Yii::t('app', 'Old Values'),
            'new_values' => \Yii::t('app', 'New Values'),
            'ip_address' => \Yii::t('app', 'Ip Address'),
            'user_agent' => \Yii::t('app', 'User Agent'),
            'request_method' => \Yii::t('app', 'Request Method'),
            'request_url' => \Yii::t('app', 'Request Url'),
            'created_at' => \Yii::t('app', 'Created At'),
        ];
    }


    public static function log(
        string  $action,
        ?string $entityType = null,
        ?string $userEntityType = null,
        ?int    $entityId = null,
        array   $oldValues = [],
        array   $newValues = [],
        ?string $description = null
    ): bool
    {
        $roles = array_keys(
            Yii::$app->authManager->getRolesByUser(Yii::$app->user->id)
        );

        if (!empty($roles)) {
            $userEntityType = implode(', ', $roles);
        }

        $model = new self();

        $model->user_id = Yii::$app->user->isGuest
            ? null
            : Yii::$app->user->id;

        $model->action = $action;
        $model->entity_type = $entityType;
        $model->user_type = $userEntityType;
        $model->entity_id = $entityId;
        $model->description = $description;

        $model->old_values = empty($oldValues)
            ? null
            : json_encode($oldValues, JSON_UNESCAPED_UNICODE);

        $model->new_values = empty($newValues)
            ? null
            : json_encode($newValues, JSON_UNESCAPED_UNICODE);

        if (Yii::$app instanceof \yii\web\Application) {
            $request = Yii::$app->request;

            $model->ip_address = $request->userIP;
            $model->user_agent = $request->userAgent;
            $model->request_method = $request->method;
            $model->request_url = $request->absoluteUrl;
        }

        return $model->save(false);
    }

    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

}
