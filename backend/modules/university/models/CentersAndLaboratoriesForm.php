<?php

namespace backend\modules\university\models;

use common\components\StatusList;
use common\models\CentersAndLaboratories;
use common\models\CentersAndLaboratoriesMl;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class CentersAndLaboratoriesForm extends Model
{
    public ?CentersAndLaboratories $centers_and_laboratories = null;
    public int $status = StatusList::STATUS_ACTIVE;
    public int $id = 0;
    public int $pos = 0;
    public string $url = '';

    public array $translations = [];

    private ?array $_languages = null;

    public function __construct(?CentersAndLaboratories $centers_and_laboratories = null, $config = [])
    {
        $this->centers_and_laboratories = $centers_and_laboratories;
        parent::__construct($config);

        if ($this->centers_and_laboratories !== null) {
            $this->id = (int)$centers_and_laboratories->id;
            $this->status = (int)$this->centers_and_laboratories->status;
            $this->pos = (int)$this->centers_and_laboratories->pos;
            $this->url = (string)$this->centers_and_laboratories->url;
            foreach ($this->centers_and_laboratories->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'text' => $translation->text,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '','text' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'pos','url'], 'required'],
            [['status', 'pos'], 'integer'],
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


        $centers_and_laboratories = $this->centers_and_laboratories ?? new CentersAndLaboratories();
        $centers_and_laboratories->status = $this->status;
        $centers_and_laboratories->pos = $this->pos;
        $centers_and_laboratories->url = $this->url;

        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$centers_and_laboratories->save()) {
                $this->addErrors($centers_and_laboratories->getErrors());
                $transaction->rollBack();

                return false;
            }


            foreach ($this->getLanguages() as $language) {
                $translation = CentersAndLaboratoriesMl::findOne([
                    'parent_id' => $centers_and_laboratories->id,
                    'lang' => $language->code,
                ]) ?? new CentersAndLaboratoriesMl();
                $translation->parent_id = $centers_and_laboratories->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->text = trim((string)$this->translations[$language->code]['text']);


                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $centers_and_laboratories->id;
            $transaction->commit();
            $this->centers_and_laboratories = $centers_and_laboratories;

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
