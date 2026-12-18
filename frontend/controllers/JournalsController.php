<?php

namespace frontend\controllers;

use common\models\Journal;
use common\models\JournalArticles;
use common\models\JournalNumbers;
use common\models\JournalSections;
use frontend\models\JournalContactForm;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\UploadedFile;

/**
 * Site controller
 */
class JournalsController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $journals = Journal::find()->where(['status' => Journal::STATUS_ACTIVE])->all();

        return $this->render('index',
            [
                'journals' => $journals
            ]
        );
    }

    public function actionDetail($slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();

        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }


        $lastNumber = JournalNumbers::find()
            ->where(['journal_id' => $journalId])
            ->orderBy([
                'year' => SORT_DESC,
                'number' => SORT_DESC
            ])
            ->one();

        if (empty($lastNumber)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $articles = JournalArticles::find()->where([
            'journal_id' => $journalId,
            'number_id' => $lastNumber->id,
            'status' => JournalArticles::STATUS_PUBLISHED
        ])->orderBy(['id' => 'DESC'])->all();


        $this->pageData['journal-p'] = $journal;

        return $this->render('detail',
            [
                'journal' => $journal,
                'lastNumber' => $lastNumber,
                'articles' => $articles
            ]
        );
    }

    public function actionNumber($number, $slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();

        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $number = JournalNumbers::find()->where(['number' => $number, 'journal_id' => $journal])->one();
        if (empty($number)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $articles = JournalArticles::find()->where([
            'journal_id' => $journalId,
            'number_id' => $number->id,
            'status' => JournalArticles::STATUS_PUBLISHED
        ])->orderBy(['id' => 'DESC'])->all();

        $this->pageData['journal-p'] = $journal;
        $this->pageData['number-p'] = $number;

        return $this->render('number',
            [
                'journal' => $journal,
                'number' => $number,
                "articles" => $articles
            ]
        );
    }

    public function actionArchivedArticles($number, $slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }
        $number = JournalNumbers::find()->where(['number' => $number, 'journal_id' => $journal])->one();
        if (empty($number)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $articles = JournalArticles::find()->where([
            'journal_id' => $journalId,
            'number_id' => $number->id,
            'status' => JournalArticles::STATUS_ARCHIVED
        ])->orderBy(['id' => 'DESC'])->all();

        $this->pageData['journal-p'] = $journal;
        $this->pageData['number-p'] = $number;

        return $this->render('archived-articles',
            [
                'journal' => $journal,
                'number' => $number,
                "articles" => $articles
            ]
        );
    }

    public function actionArticle($number, $articleId, $slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }
        $number = JournalNumbers::find()->where(['number' => $number, 'journal_id' => $journal])->one();
        if (empty($number)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $_articleId = explode('-', $articleId);
        $_articleId = end($_articleId);

        $article = JournalArticles::find()->where(['id' => $_articleId, 'status' => JournalArticles::STATUS_PUBLISHED])->one();
        if (empty($article)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }


        $this->pageData['journal-p'] = $journal;
        $this->pageData['number-p'] = $number;

        return $this->render('article',
            [
                'journal' => $journal,
                'number' => $number,
                "article" => $article
            ]
        );
    }


    function actionOnlineView($number, $articleId, $slug)
    {

        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }
        $number = JournalNumbers::find()->where(['number' => $number, 'journal_id' => $journal])->one();
        if (empty($number)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $_articleId = explode('-', $articleId);
        $_articleId = end($_articleId);

        $article = JournalArticles::find()->where(['id' => $_articleId, 'status' => JournalArticles::STATUS_PUBLISHED])->one();
        if (empty($article)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }


        $this->pageData['journal-p'] = $journal;
        $this->pageData['number-p'] = $number;


        return $this->render('online-view',
            [
                'journal' => $journal,
                'number' => $number,
                "article" => $article
            ]
        );
    }

    public function actionArchivedArticle($number, $articleId, $slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        if (empty($journal)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }
        $number = JournalNumbers::find()->where(['number' => $number, 'journal_id' => $journal])->one();
        if (empty($number)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }

        $_articleId = explode('-', $articleId);
        $_articleId = end($_articleId);

        $article = JournalArticles::find()->where(['id' => $_articleId, 'status' => JournalArticles::STATUS_ARCHIVED])->one();
        if (empty($article)) {
            return $this->redirect('/' . Yii::$app->globalData->lang . '/journals');
        }


        $this->pageData['journal-p'] = $journal;
        $this->pageData['number-p'] = $number;

        return $this->render('article',
            [
                'journal' => $journal,
                'number' => $number,
                "article" => $article
            ]
        );
    }

    public function actionAbout($slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        $this->pageData['journal-p'] = $journal;

        $JOURNAL_PURPOSE_AND_VISION = JournalSections::find()->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_PURPOSE_AND_VISION])->one();
        $JOURNAL_PUBLICATION_POLICIES = JournalSections::find()->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_PUBLICATION_POLICIES])->one();
        $JOURNAL_INDEXING = JournalSections::find()->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_INDEXING])->one();
        $JOURNAL_EDITOR_IN_CHIEF = JournalSections::find()
            ->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_EDITOR_IN_CHIEF])->one();
        $JOURNAL_INTERNATIONAL_COUNCIL = JournalSections::find()
            ->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_INTERNATIONAL_COUNCIL])->one();
        $JOURNAL_HEADINGS = JournalSections::find()
            ->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_HEADINGS])->one();


        return $this->render('about',
            [
                'journal' => $journal,
                'JOURNAL_PURPOSE_AND_VISION' => $JOURNAL_PURPOSE_AND_VISION,
                'JOURNAL_PUBLICATION_POLICIES' => $JOURNAL_PUBLICATION_POLICIES,
                'JOURNAL_INDEXING' => $JOURNAL_INDEXING,
                'JOURNAL_EDITOR_IN_CHIEF' => $JOURNAL_EDITOR_IN_CHIEF,
                'JOURNAL_INTERNATIONAL_COUNCIL' => $JOURNAL_INTERNATIONAL_COUNCIL,
                'JOURNAL_HEADINGS' => $JOURNAL_HEADINGS,
            ]
        );
    }

    public function actionForAuthors($slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();
        $this->pageData['journal-p'] = $journal;


        $JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS = JournalSections::find()->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS])->one();
        $JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES = JournalSections::find()->where(['journal_id' => $journalId, 'journal_section_type' => JournalSections::JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES])->one();

        return $this->render('for-authors',
            [
                'journal' => $journal,
                "JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS" => $JOURNAL_SECTION_MANUSCRIPT_REQUIREMENTS,
                "JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES" => $JOURNAL_SECTION_REFERENCE_FORMATTING_GUIDELINES,
            ]
        );
    }

    public function actionPublications($slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();
        $this->pageData['journal-p'] = $journal;


        $articles = JournalArticles::find()
            ->where([JournalArticles::tableName() . '.status' => JournalArticles::STATUS_PUBLISHED])
            ->innerJoin(JournalNumbers::tableName(), JournalArticles::tableName() . '.number_id = ' . JournalNumbers::tableName() . '.id')
            ->orderBy([JournalNumbers::tableName() . '.number' => 'DESC', JournalNumbers::tableName() . '.year' => 'DESC'])
            ->all();

        $numberIds = ArrayHelper::map($articles, 'number_id', 'number_id');

        $numbers = [];
        if (!empty($numberIds)) {
            $numbers = JournalNumbers::find()->where(['IN', 'id', $numberIds])->indexBy('id')->all();
        }


        return $this->render('publications',
            [
                'journal' => $journal,
                'articles' => $articles,
                'numbers' => $numbers
            ]
        );
    }

    public function actionArchive($slug)
    {
        $this->layout = 'journal';

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId),'status' => Journal::STATUS_ACTIVE])->one();
        $this->pageData['journal-p'] = $journal;

        $minYear = JournalNumbers::find()->select('year')->where(['journal_id' => $journalId])->orderBy(['year' => SORT_ASC])->one();
        $minYear = $minYear->year ?? 0;

        $maxYear = JournalNumbers::find()->select('year')->where(['journal_id' => $journalId])->orderBy(['year' => SORT_DESC])->one();
        $maxYear = $maxYear->year;

        $numbers = JournalNumbers::find()->where(['journal_id' => $journalId])->orderBy(['year' => SORT_DESC, 'number' => SORT_DESC])->all();
        $numberIds = ArrayHelper::getColumn($numbers, 'id');
        $articlesCount = [];

        if (!empty($numberIds)) {
            $articles = JournalArticles::find()->where(['IN', 'number_id', $numberIds])->andWhere(['status' => JournalArticles::STATUS_ARCHIVED])->all();
            foreach ($articles as $article) {
                if (!isset($articlesCount[$article->number_id])) {
                    $articlesCount[$article->number_id] = 0;
                }
                $articlesCount[$article->number_id]++;
            }
        }

        return $this->render('archive',
            [
                'journal' => $journal,
                'years' => $maxYear - $minYear,
                "numbers" => $numbers,
                'articlesCount' => $articlesCount,
            ]
        );
    }

    public function actionContact($slug)
    {
        $this->layout = 'journal';

        $model = new JournalContactForm();

        if ($model->load(Yii::$app->request->post())) {

            $model->uploadFile = UploadedFile::getInstance(
                $model,
                'uploadFile'
            );

            if ($model->validate()) {
                if ($model->save()) {

                    Yii::$app->session->setFlash('contactFormSubmitted');
                    return $this->refresh();
                }
            }
        }

        $journalId = explode('-', $slug);
        $journalId = end($journalId);

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();
        $this->pageData['journal-p'] = $journal;

        return $this->render('contact',
            [
                'journal' => $journal,
                'model' => $model
            ]
        );
    }
}
