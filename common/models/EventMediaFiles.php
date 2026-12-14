<?php

namespace common\models;

use common\behaviors\TFileUploadBehavior;
use Yii;

/**
 * This is the model class for table "event_media_files".
 *
 * @property int $id
 * @property int $event_id
 * @property int $status
 * @property string $file
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Events $event
 */
class EventMediaFiles extends \yii\db\ActiveRecord
{

    const IMAGE_EXTENSIONS = [
        'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'
    ];

    const DOCUMENT_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'xls', 'xlsx',
        'ppt', 'pptx', 'txt', 'csv'
    ];

    public $saveFullPath = false;

    public $mimeTypes = [];

    const UPLOAD_DIR = 'events';

    public function behaviors()
    {
        return [
            [
                'class' => TFileUploadBehavior::class,
                'attribute' => 'file',
                'scenarios' => ['default'],
                'path' => '@uploads/' . self::UPLOAD_DIR,
                'url' => '@uploadUrl/' . self::UPLOAD_DIR,
            ],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'event_media_files';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 1],
            [['event_id'], 'required'],
            [['event_id', 'status', 'created_at', 'updated_at'], 'integer'],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => Events::class, 'targetAttribute' => ['event_id' => 'id']],
            [['file'], 'file',
                'skipOnEmpty' => true,
                'extensions' => array_merge(
                    self::IMAGE_EXTENSIONS,
                    self::DOCUMENT_EXTENSIONS
                ),
                'checkExtensionByMimeType' => true,
                'maxSize' => 20 * 1024 * 1024,
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'event_id' => \Yii::t('app', 'Event ID'),
            'status' => \Yii::t('app', 'Status'),
            'file' => \Yii::t('app', 'File'),
            'created_at' => \Yii::t('app', 'Created At'),
            'updated_at' => \Yii::t('app', 'Updated At'),
        ];
    }

    /**
     * Gets query for [[Event]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEvent()
    {
        return $this->hasOne(Events::class, ['id' => 'event_id']);
    }

    public function beforeSave($insert)
    {

        if (!parent::beforeSave($insert)) {

            return false;
        }

        if ($insert) {
            $this->created_at = time();
            $this->updated_at = time();
        } else {
            $this->updated_at = time();
        }

        return true;
    }

    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if (
            ($insert || array_key_exists('file', $changedAttributes)) &&
            !empty($this->file) &&
            is_string($this->file)
        ) {
            $path = '/uploads/' . self::UPLOAD_DIR . '/'
                . basename($this->file);

            if ($this->file !== $path) {
                $this->updateAttributes([
                    'file' => $path,
                ]);
            }
        }
    }
}
