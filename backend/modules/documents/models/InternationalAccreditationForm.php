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

class InternationalAccreditationForm extends Model
{
    public int $id = 0;
    public ?Statute $international_accreditation = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public string $type = Statute::TYPE_INTERNATIONAL_ACCREDITATION;
    public string $file = '';
    public array $translations = [];

    public $international_accreditationFile = null;

    private ?array $_languages = null;

    public function __construct(?Statute $international_accreditation = null, $config = [])
    {
        $this->international_accreditation = $international_accreditation;
        parent::__construct($config);

        $this->type = Statute::TYPE_INTERNATIONAL_ACCREDITATION;
        if ($this->international_accreditation !== null) {
            $this->id = (int)$international_accreditation->id;
            $this->status = (int)$this->international_accreditation->status;
            $this->type = (string)$this->international_accreditation->type;
            $this->file = (string)$this->international_accreditation->file;
            foreach ($this->international_accreditation->translations as $translation) {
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
            [['status'], 'integer'],
            [['type'], 'string'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['type'], 'in', 'range' => array_keys(Statute::optsType())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['international_accreditationFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
            'file' => \Yii::t('app', 'File'),
            'international_accreditationFile' => \Yii::t('app', 'File'),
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

        $this->international_accreditationFile = UploadedFile::getInstance($this, 'international_accreditationFile');


        if (!$this->validate()) {
            return false;
        }


        $international_accreditation = $this->international_accreditation ?? new Statute();
        $international_accreditation->status = $this->status;
        $international_accreditation->type = $this->type;

        if ($this->international_accreditationFile) {
            $international_accreditation->file = $this->saveUpload($this->international_accreditationFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$international_accreditation->save()) {
                $this->addErrors($international_accreditation->getErrors());
                $transaction->rollBack();

                return false;
            }


            StatuteMl::deleteAll(['parent_id' => $international_accreditation->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new StatuteMl();
                $translation->parent_id = $international_accreditation->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $international_accreditation->id;
            $transaction->commit();
            $this->international_accreditation = $international_accreditation;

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
        $uploadPrefix = '/uploads/international_accreditation/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/international_accreditation';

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/international_accreditation/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/international_accreditation/' . $name;
    }
}
