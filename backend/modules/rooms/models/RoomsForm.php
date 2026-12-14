<?php

namespace backend\modules\rooms\models;

use common\components\StatusList;
use common\models\Language;
use common\models\Rooms;
use common\models\RoomsMl;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class RoomsForm extends Model
{
    public $id;
    public ?Rooms $rooms = null;
    public int $status = StatusList::STATUS_PUBLISHED;
    public int $pos = 0;
    public int $capacity = 0;

    public ?string $img = null;
    public $imageFile = null;

    public array $translations = [];

    private ?array $_languages = null;

    public function __construct(?Rooms $rooms = null, $config = [])
    {
        $this->rooms = $rooms;
        parent::__construct($config);

        if ($this->rooms !== null) {

            $this->id = (int)$this->rooms->id;

            $this->status = (int)$this->rooms->status;
            $this->pos = (int)$this->rooms->pos;
            $this->capacity = (int)$this->rooms->capacity;
            $this->img = $this->rooms->img;

            foreach ($this->rooms->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'building' => $translation->building,
                    'equipment' => $translation->equipment,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'building' => '', 'equipment' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'pos','capacity'], 'required'],
            [['status', 'pos','capacity'], 'integer'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Position'),
            'capacity' => \Yii::t('app', 'Capacity'),
            'imageFile' => \Yii::t('app', 'Image'),
            'id' => \Yii::t('app', 'ID'),
            'img' => \Yii::t('app', 'Image'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = trim((string)($data['title'] ?? ''));

            if ($title === '') {
                $this->addError("translations[{$language->code}][title]", \Yii::t('app', 'Title is required for {value1}.', ['value1' => $language->name]));
            }
        }
    }

    public function save(): bool
    {

        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');

        if (!$this->validate()) {
            return false;
        }

        $rooms = $this->rooms ?? new Rooms();
        $rooms->status = $this->status;
        $rooms->pos = $this->pos;
        $rooms->capacity = $this->capacity;

        if ($this->imageFile !== null) {
            $rooms->img = $this->saveUpload($this->imageFile);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$rooms->save()) {
                $this->addErrors($rooms->getErrors());
                $transaction->rollBack();

                return false;
            }

            RoomsMl::deleteAll(['parent_id' => $rooms->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new RoomsMl();
                $translation->parent_id = $rooms->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->building = trim((string)$this->translations[$language->code]['building']);
                $translation->equipment = trim((string)$this->translations[$language->code]['equipment']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $rooms->id;
            $transaction->commit();
            $this->rooms = $rooms;

            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    /**
     * @return Language[]
     */
    public function getLanguages(): array
    {
        if ($this->_languages === null) {
            $this->_languages = Language::find()
                ->where(['is_active' => 1])
                ->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])
                ->all();
        }

        return $this->_languages;
    }

    protected function saveUpload(UploadedFile $file): string
    {
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/rooms';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/rooms/' . $name;
    }
}
