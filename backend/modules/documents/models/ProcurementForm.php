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

class ProcurementForm extends Model
{
    public int $id = 0;
    public ?Statute $procurement = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public string $type = Statute::TYPE_STATUTE;
    public int $year;
    public string $file = '';
    public array $translations = [];

    public $procurementFile = null;

    private ?array $_languages = null;

    public function __construct(?Statute $procurement = null, $config = [])
    {
        $this->procurement = $procurement;
        parent::__construct($config);

        $this->year = date('Y');
        $this->type = Statute::TYPE_PROCUREMENT;
        if ($this->procurement !== null) {
            $this->id = (int)$procurement->id;
            $this->status = (int)$this->procurement->status;
            $this->type = (string)$this->procurement->type;
            $this->year = (int)$this->procurement->year;
            $this->file = (string)$this->procurement->file;
            foreach ($this->procurement->translations as $translation) {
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
            [['procurementFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
            'year' => \Yii::t('app', 'year'),
            'file' => \Yii::t('app', 'File'),
            'procurementFile' => \Yii::t('app', 'File'),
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

        $this->procurementFile = UploadedFile::getInstance($this, 'procurementFile');


        if (!$this->validate()) {
            return false;
        }


        $procurement = $this->procurement ?? new Statute();
        $procurement->status = $this->status;
        $procurement->type = $this->type;
        $procurement->year = $this->year;


        if ($this->procurementFile) {
            $procurement->file = $this->saveUpload($this->procurementFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$procurement->save()) {
                $this->addErrors($procurement->getErrors());
                $transaction->rollBack();

                return false;
            }


            StatuteMl::deleteAll(['parent_id' => $procurement->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new StatuteMl();
                $translation->parent_id = $procurement->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $procurement->id;
            $transaction->commit();
            $this->procurement = $procurement;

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
        $uploadPrefix = '/uploads/procurement/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/procurement';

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/procurement/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/procurement/' . $name;
    }
}
