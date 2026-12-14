<?php

namespace backend\modules\education\models;

use common\components\StatusList;
use common\models\Language;
use common\models\Schedule;
use common\models\ScheduleMl;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class ScheduleForm extends Model
{
    public ?Schedule $schedule = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public int $id = 0;
    public int $year = 0;
    public int $course = 0;
    public int $faculty_id = 0;
    public int $chair_id = 0;
    public string $file = '';
    public array $translations = [];

    public $scheduleFile = null;

    private ?array $_languages = null;

    public function __construct(?Schedule $schedule = null, $config = [])
    {
        $this->schedule = $schedule;
        parent::__construct($config);

        if ($this->schedule !== null) {
            $this->id = (int)$schedule->id;
            $this->status = (int)$this->schedule->status;
            $this->year = (int)$this->schedule->year;
            $this->course = (int)$this->schedule->course;
            $this->faculty_id = (int)$this->schedule->faculty_id;
            $this->chair_id = (int)$this->schedule->chair_id;
            $this->file = (string)$this->schedule->file;
            foreach ($this->schedule->translations as $translation) {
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
            [['status', 'year', 'course', 'faculty_id', 'chair_id'], 'required'],
            [['status', 'year', 'course', 'faculty_id', 'chair_id'], 'integer'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [
                ['scheduleFile'],
                'file',
                'skipOnEmpty' => !empty($this->file),
                'extensions' => ['pdf', 'docx', 'doc'],
                'uploadRequired' => \Yii::t('app', 'Please upload a file.'),
            ],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'year' => \Yii::t('app', 'Year'),
            'course' => \Yii::t('app', 'Course'),
            'faculty_id' => \Yii::t('app', 'Faculty'),
            'chair_id' => \Yii::t('app', 'Chair'),
            'scheduleFile' => \Yii::t('app', 'File'),
            'id' => \Yii::t('app', 'ID'),
            'file' => \Yii::t('app', 'File'),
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

        $this->scheduleFile = UploadedFile::getInstance($this, 'scheduleFile');


        if (!$this->validate()) {
            return false;
        }


        $schedule = $this->schedule ?? new Schedule();
        $schedule->status = $this->status;
        $schedule->year = $this->year;
        $schedule->course = $this->course;
        $schedule->faculty_id = $this->faculty_id;
        $schedule->chair_id = $this->chair_id;

        if ($this->scheduleFile) {
            $schedule->file = $this->saveUpload($this->scheduleFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$schedule->save()) {
                $this->addErrors($schedule->getErrors());
                $transaction->rollBack();

                return false;
            }


            ScheduleMl::deleteAll(['parent_id' => $schedule->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new ScheduleMl();
                $translation->parent_id = $schedule->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);


                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $schedule->id;
            $transaction->commit();
            $this->schedule = $schedule;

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
        $uploadPrefix = '/uploads/education-levels/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/education-levels';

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/schedule';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/schedule/' . $name;
    }
}
