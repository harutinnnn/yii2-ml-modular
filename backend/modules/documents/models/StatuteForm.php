<?php

namespace backend\modules\documents\models;

use common\components\StatusList;
use common\models\Language;
use common\models\Statute;
use common\models\StatuteMl;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class StatuteForm extends Model
{
    public int $id = 0;
    public ?Statute $statute = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public string $type = Statute::TYPE_STATUTE;
    public int $year;
    public string $file = '';
    public array $translations = [];

    public $statuteFile = null;

    private ?array $_languages = null;

    public function __construct(?Statute $statute = null, $config = [])
    {
        $this->statute = $statute;
        parent::__construct($config);

        $this->year = date('Y');
        $this->type = Statute::TYPE_STATUTE;
        if ($this->statute !== null) {
            $this->id = (int)$statute->id;
            $this->status = (int)$this->statute->status;
            $this->type = (string)$this->statute->type;
            $this->year = (int)$this->statute->year;
            $this->file = (string)$this->statute->file;
            foreach ($this->statute->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status'], 'required'],
            [['status', 'year'], 'integer'],
            [['type'], 'string'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['type'], 'in', 'range' => array_keys(Statute::optsType())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['statuteFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
            'year' => \Yii::t('app', 'year'),
            'file' => \Yii::t('app', 'File'),
            'statuteFile' => \Yii::t('app', 'File'),
            'id' => \Yii::t('app', 'ID'),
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

        $this->statuteFile = UploadedFile::getInstance($this, 'statuteFile');


        if (!$this->validate()) {
            return false;
        }


        $statute = $this->statute ?? new Statute();
        $statute->status = $this->status;
        $statute->type = $this->type;
        $statute->year = $this->year;


        if ($this->statuteFile) {
            $statute->file = $this->saveUpload($this->statuteFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$statute->save()) {
                $this->addErrors($statute->getErrors());
                $transaction->rollBack();

                return false;
            }


            StatuteMl::deleteAll(['parent_id' => $statute->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new StatuteMl();
                $translation->parent_id = $statute->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $statute->id;
            $transaction->commit();
            $this->statute = $statute;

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

    private function deleteUploads(array $paths): void
    {
        $uploadPrefix = '/uploads/statute/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/statute';

        foreach ($paths as $path) {
            if (!is_string($path)) {
                continue;
            }

            $fileName = basename($path);
            if ($path !== $uploadPrefix . $fileName) {
                continue;
            }

            $filePath = $basePath . '/' . $fileName;
            if (is_file($filePath)) {
                @unlink($filePath);
            }
        }
    }

    protected function saveUpload(UploadedFile $file): string
    {
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/statute/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/statute/' . $name;
    }
}
