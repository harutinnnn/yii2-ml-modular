<?php

namespace backend\modules\faculties\models;

use common\models\ChairEducationProgrammLcp;
use common\models\Chairs;
use common\models\ChairsMl;
use common\models\ChairStaffLcp;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class ChairsForm extends Model
{
    public $id;
    public ?Chairs $chairs = null;
    public int $status = Chairs::STATUS_PUBLISHED;
    public int $pos = 1;
    public ?string $image = null;
    public int $faculty_id = 0;
    public int $head_of_department = 0;
    public array $translations = [];
    public $imageFile = null;
    public $programs = [];
    public $staff = [];

    private ?array $_languages = null;

    public function __construct(?Chairs $chairs = null, $config = [])
    {
        $this->chairs = $chairs;
        parent::__construct($config);

        if ($this->chairs !== null) {
            $this->id = (int)$this->chairs->id;
            $this->status = (int)$this->chairs->status;
            $this->pos = (int)$this->chairs->pos;
            $this->image = $this->chairs->image;
            $this->faculty_id = (int)$this->chairs->faculty_id;
            $this->head_of_department = (int)$this->chairs->head_of_department;


            $this->programs =  ArrayHelper::getColumn($this->chairs->chairEducationProgrammLcp,'education_programm_id');
            $this->staff =  ArrayHelper::getColumn($this->chairs->chairStaff,'user_id');


            foreach ($this->chairs->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'text' => $translation->text,
                    'about_chair' => $translation->about_chair,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'text' => '','about_chair' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'pos', 'faculty_id'], 'required'],
            [['status', 'pos', 'faculty_id','head_of_department'], 'integer'],
            [['status'], 'in', 'range' => array_keys(Chairs::statusOptions())],
            [['translations'], 'safe'],
            [['programs'], 'each', 'rule' => ['integer']],
            [['staff'], 'each', 'rule' => ['integer']],
            [['translations'], 'validateTranslations'],
            [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Position'),
            'faculty_id' => \Yii::t('app', 'Faculty'),
            'head_of_department' => \Yii::t('app', 'Head of department'),
            'imageFile' => \Yii::t('app', 'Image'),
            'programs' => \Yii::t('app', 'Educational programs(optional)'),
            'staff' => \Yii::t('app', 'Staff(optional)'),
            'id' => \Yii::t('app', 'ID'),
            'image' => \Yii::t('app', 'Image'),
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

            if ($title === '') {
                $this->addError("translations[{$language->code}][about_chair]", \Yii::t('app', 'About chair is required for {value1}.', ['value1' => $language->name]));
            }

        }
    }

    public function save(): bool
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');

        if (!$this->validate()) {
            return false;
        }

        $chairs = $this->chairs ?? new Chairs();
        $chairs->status = $this->status;
        $chairs->pos = $this->pos;
        $chairs->faculty_id = $this->faculty_id;
        $chairs->head_of_department = $this->head_of_department;

        if ($this->imageFile !== null) {
            $chairs->image = $this->saveUpload($this->imageFile);
        }


        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$chairs->save()) {
                $this->addErrors($chairs->getErrors());
                $transaction->rollBack();

                return false;
            }

            if ($chairs['id']) {

                ChairEducationProgrammLcp::deleteAll(['chair_id' => $chairs['id']]);


                if (!empty($this->programs)) {

                    foreach ($this->programs as $program) {
                        $chairEducationProgrammLcp = new ChairEducationProgrammLcp();
                        $chairEducationProgrammLcp->chair_id = $chairs['id'];
                        $chairEducationProgrammLcp->education_programm_id = $program;
                        $chairEducationProgrammLcp->save();
                    }
                }


                ChairStaffLcp::deleteAll(['chair_id' => $chairs['id']]);
                if (!empty($this->staff)) {

                    foreach ($this->staff as $staff) {
                        $chairStaffLcp = new ChairStaffLcp();
                        $chairStaffLcp->chair_id = $chairs['id'];
                        $chairStaffLcp->user_id = $staff;
                        $chairStaffLcp->save();
                    }
                }

            }

            ChairsMl::deleteAll(['chair_id' => $chairs->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new ChairsMl();
                $translation->chair_id = $chairs->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->text = trim((string)$this->translations[$language->code]['text']);
                $translation->about_chair = trim((string)$this->translations[$language->code]['about_chair']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $this->id = $chairs->id;
            $transaction->commit();
            $this->chairs = $chairs;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/chairs';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/chairs/' . $name;
    }
}
