<?php

namespace backend\modules\faq\models;

use common\components\StatusList;
use common\models\Faq;
use common\models\FaqMl;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class FaqForm extends Model
{
    public $id;
    public ?Faq $faq = null;
    public int $status = StatusList::STATUS_PUBLISHED;
    public int $pos = 0;
    public array $translations = [];

    private ?array $_languages = null;

    public function __construct(?Faq $faq = null, $config = [])
    {
        $this->faq = $faq;
        parent::__construct($config);

        if ($this->faq !== null) {

            $this->id = (int)$this->faq->id;
            $this->status = (int)$this->faq->status;
            $this->pos = (int)$this->faq->pos;
            foreach ($this->faq->translations as $translation) {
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
            [['status','pos'], 'required'],
            [['status','pos'], 'integer'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'position'),
            'id' => \Yii::t('app', 'ID'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = trim((string)($data['title'] ?? ''));
            $text = trim((string)($data['text'] ?? ''));

            if ($title === '') {
                $this->addError("translations[{$language->code}][title]", \Yii::t('app', 'Title is required for {value1}.', ['value1' => $language->name]));
            }
            if ($text === '') {
                $this->addError("translations[{$language->code}][text]", \Yii::t('app', 'Text is required for {value1}.', ['value1' => $language->name]));
            }
        }
    }

    public function save(): bool
    {

        if (!$this->validate()) {
            return false;
        }


        $faq = $this->faq ?? new Faq();
        $faq->status = $this->status;
        $faq->pos = $this->pos;

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$faq->save()) {
                $this->addErrors($faq->getErrors());
                $transaction->rollBack();

                return false;
            }


            FaqMl::deleteAll(['parent_id' => $faq->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new FaqMl();
                $translation->parent_id = $faq->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->text = trim((string)$this->translations[$language->code]['text']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $faq->id;
            $transaction->commit();
            $this->faq = $faq;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/faq';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/faq/' . $name;
    }
}
