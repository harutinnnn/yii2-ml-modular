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

class JobsForm extends Model
{
    public int $id = 0;
    public ?Statute $jobs = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public string $type = Statute::TYPE_JOB_VACANCIES;
    public int $year;
    public string $file = '';
    public array $translations = [];

    public $jobsFile = null;

    private ?array $_languages = null;

    public function __construct(?Statute $jobs = null, $config = [])
    {
        $this->jobs = $jobs;
        parent::__construct($config);

        $this->year = date('Y');
        $this->type = Statute::TYPE_JOB_VACANCIES;
        if ($this->jobs !== null) {
            $this->id = (int)$jobs->id;
            $this->status = (int)$this->jobs->status;
            $this->type = (string)$this->jobs->type;
            $this->year = (int)$this->jobs->year;
            $this->file = (string)$this->jobs->file;
            foreach ($this->jobs->translations as $translation) {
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
            [['jobsFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
            'year' => \Yii::t('app', 'year'),
            'file' => \Yii::t('app', 'File'),
            'jobsFile' => \Yii::t('app', 'File'),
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

        $this->jobsFile = UploadedFile::getInstance($this, 'jobsFile');


        if (!$this->validate()) {
            return false;
        }


        $jobs = $this->jobs ?? new Statute();
        $jobs->status = $this->status;
        $jobs->type = $this->type;
        $jobs->year = $this->year;


        if ($this->jobsFile) {
            $jobs->file = $this->saveUpload($this->jobsFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$jobs->save()) {
                $this->addErrors($jobs->getErrors());
                $transaction->rollBack();

                return false;
            }


            StatuteMl::deleteAll(['parent_id' => $jobs->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new StatuteMl();
                $translation->parent_id = $jobs->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $jobs->id;
            $transaction->commit();
            $this->jobs = $jobs;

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
        $uploadPrefix = '/uploads/jobs/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/jobs';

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/jobs/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/jobs/' . $name;
    }
}
