<?php

namespace backend\modules\news\models;

use common\models\Announcements;
use common\models\AnnouncementsMl;
use common\models\AnnouncementTagsLcp;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class AnnouncementsForm extends Model
{
    public $id;
    public ?Announcements $announcements = null;
    public int $status = Announcements::STATUS_PUBLISHED;
    public int $category_id = 0;
    public string|null $date = null;
    public ?string $image = null;
    public array $translations = [];
    public $imageFile = null;

    public $tags = [];

    private ?array $_languages = null;

    public function __construct(?Announcements $announcements = null, $config = [])
    {
        $this->announcements = $announcements;
        parent::__construct($config);

        if ($this->announcements !== null) {

            $this->id = (int)$this->announcements->id;
            $this->status = (int)$this->announcements->status;
            $this->category_id = (int)$this->announcements->category_id;
            $this->date = (string)$this->announcements->date;
            $this->image = $this->announcements->image;

            if (isset($announcements->tags) && !empty($announcements->tags)) {
                $this->tags = ArrayHelper::getColumn($announcements->tags, 'tag_id');
            }

            foreach ($this->announcements->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'text' => $translation->text,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'text' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'category_id','date'], 'required'],
            [['status', 'category_id'], 'integer'],
            [['date'], 'string'],
            [['status'], 'in', 'range' => array_keys(Announcements::statusOptions())],
            [['tags'], 'each', 'rule' => ['integer']],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations', 'skipOnEmpty' => false],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'category_id' => \Yii::t('app', 'Category'),
            'date' => \Yii::t('app', 'Date'),
            'imageFile' => \Yii::t('app', 'Image'),
            'tags' => \Yii::t('app', 'Tags'),
            'id' => \Yii::t('app', 'ID'),
            'image' => \Yii::t('app', 'Image'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        if ($this->getCompleteTranslations() === []) {
            $this->addError($attribute, \Yii::t('app', 'Fill in the title and text in at least one language.'));
        }
    }

    private function getCompleteTranslations(): array
    {
        $translations = [];
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
            $text = is_string($data['text'] ?? null) ? trim($data['text']) : '';
            $editorData = json_decode($text, true);

            if ($title !== '' && $text !== ''
                && (!is_array($editorData) || !empty($editorData['blocks']))) {
                $translations[$language->code] = [
                    'title' => $title,
                    'text' => $text,
                ];
            }
        }

        return $translations;
    }

    public function save(): bool
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');

        if (!$this->validate()) {
            return false;
        }

        $announcements = $this->announcements ?? new Announcements();
        $announcements->status = $this->status;
        $announcements->category_id = $this->category_id;
        $announcements->date = $this->date;

        if ($this->imageFile !== null) {
            $announcements->image = $this->saveUpload($this->imageFile);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$announcements->save()) {
                $this->addErrors($announcements->getErrors());
                $transaction->rollBack();

                return false;
            }

            if ($announcements['id']) {
                AnnouncementTagsLcp::deleteAll(['news_id' => $announcements['id']]);

                if (!empty($this->tags)) {

                    foreach ($this->tags as $tag) {

                        $newsTagsLcp = new AnnouncementTagsLcp();
                        $newsTagsLcp->news_id = $announcements['id'];
                        $newsTagsLcp->tag_id = $tag;
                        $newsTagsLcp->save();
                    }
                }
            }

            $translations = $this->getCompleteTranslations();
            AnnouncementsMl::deleteAll(['announcements_id' => $announcements->id, 'lang' => array_keys($translations)]);

            foreach ($translations as $lang => $data) {
                $translation = new AnnouncementsMl();
                $translation->announcements_id = $announcements->id;
                $translation->lang = $lang;
                $translation->title = $data['title'];
                $translation->text = $data['text'];

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $announcements->id;
            $transaction->commit();
            $this->announcements = $announcements;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/announcements';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/announcements/' . $name;
    }
}
