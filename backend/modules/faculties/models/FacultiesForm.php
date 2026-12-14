<?php

namespace backend\modules\faculties\models;

use common\models\Faculties;
use common\models\FacultiesMl;
use common\models\FacultyEducationLevelsLcp;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class FacultiesForm extends Model
{
    public $id;
    public ?Faculties $faculties = null;
    public int $status = Faculties::STATUS_PUBLISHED;
    public int $pos = 1;
    public int $dekan = 0;
    public int $sub_dekan = 0;
    public array $translations = [];
    public array $education_levels = [];

    public string $statute_file = '';
    public $statuteFile = null;

    private ?array $_languages = null;

    public function __construct(?Faculties $faculties = null, $config = [])
    {
        $this->faculties = $faculties;
        parent::__construct($config);

        if ($this->faculties !== null) {
            $this->id = (int)$this->faculties->id;
            $this->status = (int)$this->faculties->status;
            $this->pos = (int)$this->faculties->pos;
            $this->dekan = (int)$this->faculties->dekan;
            $this->sub_dekan = (int)$this->faculties->sub_dekan;
            $this->statute_file = (string)$this->faculties->statute_file;
            foreach ($this->faculties->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'text' => $translation->text,
                    'about_faculty' => $translation->about_faculty,
                ];
            }
        }

        if (isset($faculties->educationLevels) && !empty($faculties->educationLevels)) {
            $this->education_levels = ArrayHelper::getColumn($faculties->educationLevels, 'education_level_id');
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'text' => '', 'about_faculty' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'pos'], 'required'],
            [['status', 'pos','dekan','sub_dekan'], 'integer'],
            [['education_levels'], 'each', 'rule' => ['integer']],
            [['status'], 'in', 'range' => array_keys(Faculties::statusOptions())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['statuteFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['pdf', 'docx', 'doc', 'xls', 'xlsx']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Position'),
            'dekan' => \Yii::t('app', 'Dekan'),
            'sub_dekan' => \Yii::t('app', 'Sub Dekan'),
            'education_levels' => \Yii::t('app', 'Education levels'),
            'statuteFile' => \Yii::t('app', 'File'),
            'id' => \Yii::t('app', 'ID'),
            'statute_file' => \Yii::t('app', 'Statute File'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = trim((string)($data['title'] ?? ''));
//            $text = trim((string) ($data['text'] ?? ''));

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

        $faculties = $this->faculties ?? new Faculties();
        $faculties->status = $this->status;
        $faculties->pos = $this->pos;
        $faculties->dekan = $this->dekan;
        $faculties->sub_dekan = $this->sub_dekan;


        if ($this->statuteFile) {
            $faculties->statute_file = $this->saveUpload($this->statuteFile);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$faculties->save()) {
                $this->addErrors($faculties->getErrors());
                $transaction->rollBack();

                return false;
            }


            if ($faculties['id']) {

                FacultyEducationLevelsLcp::deleteAll(['faculty_id' => $faculties['id']]);

                if (!empty($this->education_levels)) {


                    foreach ($this->education_levels as $education_level) {

                        $facultyEducationLevelsLcp = new FacultyEducationLevelsLcp();
                        $facultyEducationLevelsLcp->faculty_id = $faculties['id'];
                        $facultyEducationLevelsLcp->education_level_id = $education_level;
                        $facultyEducationLevelsLcp->save();
                    }
                }
            }

            FacultiesMl::deleteAll(['faculty_id' => $faculties->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new FacultiesMl();
                $translation->faculty_id = $faculties->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->text = trim((string)$this->translations[$language->code]['text']);
                $translation->about_faculty = trim((string)$this->translations[$language->code]['about_faculty']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $faculties->id;
            $transaction->commit();
            $this->faculties = $faculties;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/faculty/';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/faculty/' . $name;
    }
}
