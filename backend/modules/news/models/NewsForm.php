<?php

namespace backend\modules\news\models;

use common\models\Language;
use common\models\News;
use common\models\NewsMl;
use common\models\NewsTagsLcp;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class NewsForm extends Model
{
    public $id;
    public ?News $news = null;
    public int $status = News::STATUS_PUBLISHED;
    public int $category_id = 0;
    public string|null $date = null;
    public ?string $image = null;
    public array $translations = [];
    public $imageFile = null;

    private ?array $_languages = null;

    public $tags = [];

    public function __construct(?News $news = null, $config = [])
    {
        $this->news = $news;
        parent::__construct($config);

        if ($this->news !== null) {

            $this->id = (int)$this->news->id;
            $this->status = (int)$this->news->status;
            $this->category_id = (int)$this->news->category_id;
            $this->date = (string)$this->news->date;
            $this->image = $this->news->image;

            if (isset($news->tags) && !empty($news->tags)) {
                $this->tags = ArrayHelper::getColumn($news->tags, 'tag_id');
            }

            foreach ($this->news->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'text' => $translation->text,
                    'short' => $translation->short,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'text' => '','short' => ''],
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
            [['tags'], 'each', 'rule' => ['integer']],
            [['status'], 'in', 'range' => array_keys(News::statusOptions())],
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
            $this->addError($attribute, \Yii::t('app', 'Fill in the title, short description, and text in at least one language.'));
        }
    }

    private function getCompleteTranslations(): array
    {
        $translations = [];
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
            $short = is_string($data['short'] ?? null) ? trim($data['short']) : '';
            $text = is_string($data['text'] ?? null) ? trim($data['text']) : '';
            $editorData = json_decode($text, true);

            if ($title !== '' && $short !== '' && $text !== ''
                && (!is_array($editorData) || !empty($editorData['blocks']))) {
                $translations[$language->code] = ['title' => $title, 'short' => $short, 'text' => $text];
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

        $news = $this->news ?? new News();
        $news->status = $this->status;
        $news->category_id = $this->category_id;
        $news->date = $this->date;

        if ($this->imageFile !== null) {
            $news->image = $this->saveUpload($this->imageFile);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$news->save()) {
                $this->addErrors($news->getErrors());
                $transaction->rollBack();

                return false;
            }

            if ($news['id']) {
                NewsTagsLcp::deleteAll(['news_id' => $news['id']]);

                if (!empty($this->tags)) {

                    foreach ($this->tags as $tag) {

                        $newsTagsLcp = new NewsTagsLcp();
                        $newsTagsLcp->news_id = $news['id'];
                        $newsTagsLcp->tag_id = $tag;
                        $newsTagsLcp->save();
                    }
                }
            }

            $translations = $this->getCompleteTranslations();
            NewsMl::deleteAll(['news_id' => $news->id, 'lang' => array_keys($translations)]);

            foreach ($translations as $lang => $data) {
                $translation = new NewsMl();
                $translation->news_id = $news->id;
                $translation->lang = $lang;
                $translation->title = $data['title'];
                $translation->text = $data['text'];
                $translation->short = $data['short'];

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $news->id;
            $transaction->commit();
            $this->news = $news;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/news';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/news/' . $name;
    }
}
