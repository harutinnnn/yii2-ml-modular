<?php

namespace backend\modules\university\models;

use common\components\StatusList;
use common\models\Language;
use common\models\Subdivisions;
use common\models\SubdivisionsMl;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class SubdivisionsForm extends Model
{
    public ?Subdivisions $subdivisions = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public int $id = 0;
    public int $pos = 0;
    public string $phone = '';
    public string $email = '';
    public string $url = '';

    public array $translations = [];

    private ?array $_languages = null;

    public function __construct(?Subdivisions $subdivisions = null, $config = [])
    {
        $this->subdivisions = $subdivisions;
        parent::__construct($config);

        if ($this->subdivisions !== null) {
            $this->id = (int)$subdivisions->id;
            $this->status = (int)$this->subdivisions->status;
            $this->pos = (int)$this->subdivisions->pos;
            $this->phone = (string)$this->subdivisions->phone;
            $this->email = (string)$this->subdivisions->email;
            $this->url = (string)$this->subdivisions->url;
            foreach ($this->subdivisions->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title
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
            [['status', 'pos', 'email', 'phone', 'url'], 'required'],
            [['status', 'pos'], 'integer'],
            [['phone', 'email'], 'string'],
            [['email'], 'email'],
            [['status'], 'in', 'range' => array_keys(StatusList::statusOptionsShort())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'url' => \Yii::t('app', 'Url'),
            'pos' => \Yii::t('app', 'Position'),
            'phone' => \Yii::t('app', 'Phone'),
            'email' => \Yii::t('app', 'Email'),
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

        if (!$this->validate()) {
            return false;
        }


        $subdivisions = $this->subdivisions ?? new Subdivisions();
        $subdivisions->status = $this->status;
        $subdivisions->pos = $this->pos;
        $subdivisions->phone = $this->phone;
        $subdivisions->email = $this->email;
        $subdivisions->url = $this->url;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$subdivisions->save()) {
                $this->addErrors($subdivisions->getErrors());
                $transaction->rollBack();

                return false;
            }


            foreach ($this->getLanguages() as $language) {
                $translation = SubdivisionsMl::findOne([
                    'parent_id' => $subdivisions->id,
                    'lang' => $language->code,
                ]) ?? new SubdivisionsMl();
                $translation->parent_id = $subdivisions->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);


                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $subdivisions->id;
            $transaction->commit();
            $this->subdivisions = $subdivisions;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/university';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/university/' . $name;
    }
}
