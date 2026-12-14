<?php

namespace backend\modules\journal\models;

use common\models\JournalArticles;
use common\models\JournalArticlesMl;
use common\models\Language;
use Yii;
use yii\base\Model;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class JournalArticleForm extends Model
{
    public ?JournalArticles $journalArticle = null;
    public string $status = JournalArticles::STATUS_UNDER_REVIEW;
    public int $journal_id = 0;
    public int $number_id = 0;
    public string $doi = "";
    public string|null $keywords = "";
    public int|null $first_page = 1;
    public int|null $last_page = 1;
    public array $translations = [];

    private ?array $_languages = null;

    public function __construct(?JournalArticles $journalArticle = null, $config = [])
    {
        $this->journalArticle = $journalArticle;
        parent::__construct($config);

        if ($this->journalArticle !== null) {

            $this->status = (string)$this->journalArticle->status;
            $this->doi = $this->journalArticle->doi;
            $this->keywords = $this->journalArticle->keywords;
            $this->first_page = $this->journalArticle->first_page;


            $this->last_page = $this->journalArticle->last_page;

            foreach ($this->journalArticle->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'description' => $translation->description,
                    'abstract' => $translation->abstract,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge(
                ['title' => '', 'description' => '', 'abstract' => ''],
                $this->translations[$language->code] ?? []
            );
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'doi','keywords', 'first_page', 'last_page'], 'required'],
            [['status',], 'string'],
            [['status'], 'in', 'range' => array_keys(JournalArticles::optsStatus())],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'number' => \Yii::t('app', 'Number'),
            'doi' => \Yii::t('app', 'Doi prefix'),
            'keywords' => \Yii::t('app', 'Keywords'),
            'first_page' => \Yii::t('app', 'First page'),
            'last_page' => \Yii::t('app', 'Last page'),
            'journal_id' => \Yii::t('app', 'Journal ID'),
            'number_id' => \Yii::t('app', 'Number ID'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            $title = trim((string)($data['title'] ?? ''));
            $description = trim((string)($data['description'] ?? ''));
            $abstract = trim((string)($data['abstract'] ?? ''));

            if ($title === '') {
                $this->addError("translations[{$language->code}][title]", \Yii::t('app', 'Title is required for {value1}.', ['value1' => $language->name]));
            }

            if ($description === '') {
                $this->addError("translations[{$language->code}][description]", \Yii::t('app', 'Description is required for {value1}.', ['value1' => $language->name]));
            }

            if ($abstract === '') {
                $this->addError("translations[{$language->code}][abstract]", \Yii::t('app', 'Abstract is required for {value1}.', ['value1' => $language->name]));
            }
        }
    }

    public function save($journalId, $number_id): bool
    {


        $this->journal_id = intval($journalId);
        $this->number_id = intval($number_id);

        if (!$this->validate()) {
            return false;
        }


        $journalArticle = $this->journalArticle ?? new JournalArticles();
        $journalArticle->status = $this->status;
        $journalArticle->doi = $this->doi;
        $journalArticle->keywords = $this->keywords;
        $journalArticle->first_page = $this->first_page;
        $journalArticle->last_page = $this->last_page;
        $journalArticle->journal_id = $this->journal_id;
        $journalArticle->number_id = $this->number_id;



        $transaction = Yii::$app->db->beginTransaction();

        try {
            if (!$journalArticle->save()) {
                $this->addErrors($journalArticle->getErrors());
                $transaction->rollBack();

                return false;
            }

            JournalArticlesMl::deleteAll(['article_id' => $journalArticle->id]);

            foreach ($this->getLanguages() as $language) {
                $translation = new JournalArticlesMl();
                $translation->article_id = $journalArticle->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$this->translations[$language->code]['title']);
                $translation->description = trim((string)$this->translations[$language->code]['description']);
                $translation->abstract = trim((string)$this->translations[$language->code]['abstract']);

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();

                    return false;
                }
            }

            $transaction->commit();
            $this->journalArticle = $journalArticle;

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
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/journal';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);

        return '/uploads/journal/' . $name;
    }
}
