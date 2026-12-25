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

class ReportsForm extends Model
{
    public int $id = 0;
    public ?Statute $reports = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public string $type = Statute::TYPE_REPORTS;
//    public int $category_id;
    public $p_id = null;
    public string $file = '';
    public array $translations = [];

    public $reportsFile = null;

    private ?array $_languages = null;

    public function __construct(?Statute $reports = null, $config = [])
    {
        $this->reports = $reports;
        parent::__construct($config);

        $this->type = Statute::TYPE_REPORTS;
        if ($this->reports !== null) {
            $this->id = (int)$reports->id;
            $this->status = (int)$this->reports->status;
            $this->type = (string)$this->reports->type;
            $this->p_id = $this->reports->p_id;
            $this->file = (string)$this->reports->file;
            foreach ($this->reports->translations as $translation) {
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
            [
                ['p_id'],
                'filter',
                'filter' => static function ($value) {
                    return empty($value) ? null : (int) $value;
                },
                'skipOnEmpty' => false,
            ],

            [['p_id'], 'integer'],
            [['p_id'], 'default', 'value' => null],
            [['status'], 'required'],
            [['status'], 'integer'],
            [['type'], 'string'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['type'], 'in', 'range' => array_keys(Statute::optsType())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['reportsFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'type' => \Yii::t('app', 'Type'),
//            'category_id' => \Yii::t('app', 'Category'),
            'p_id' => \Yii::t('app', 'parent_category'),
            'file' => \Yii::t('app', 'File'),
            'reportsFile' => \Yii::t('app', 'File'),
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

        $this->reportsFile = UploadedFile::getInstance($this, 'reportsFile');


        if (!$this->validate()) {
            return false;
        }

        $reports = $this->reports ?? new Statute();
        $reports->status = $this->status;
        $reports->type = $this->type;
        $reports->p_id = $this->p_id > 0
            ? (int) $this->p_id
            : null;


        if ($this->reportsFile) {
            $reports->file = $this->saveUpload($this->reportsFile);
        }

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$reports->save()) {
                $this->addErrors($reports->getErrors());
                $transaction->rollBack();

                return false;
            }


            StatuteMl::deleteAll(['parent_id' => $reports->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new StatuteMl();
                $translation->parent_id = $reports->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $reports->id;
            $transaction->commit();
            $this->reports = $reports;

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
        $uploadPrefix = '/uploads/reports/';
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/reports';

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/reports/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/reports/' . $name;
    }
}
