<?php

namespace frontend\controllers;

use common\models\Journal;
use common\models\JournalArticles;
use common\models\JournalNumbers;
use Yii;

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

        $journals = Journal::find()->all();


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

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();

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

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();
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

        return $this->render('number',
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

        $journal = Journal::find()->where(['id' => intval($journalId)])->one();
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


        return $this->render('article',
            [
                'journal' => $journal,
                'number' => $number,
                "article" => $article
            ]
        );
    }


    public function actionAbout()
    {
        $this->layout = 'journal';

        return $this->render('about',
            [
            ]
        );
    }
    public function actionForAuthors()
    {
        $this->layout = 'journal';

        return $this->render('for-authors',
            [
            ]
        );
    }

    public function actionPublications()
    {
        $this->layout = 'journal';

        return $this->render('publications',
            [
            ]
        );
    }
    public function actionArchive()
    {
        $this->layout = 'journal';

        return $this->render('archive',
            [
            ]
        );
    }

    public function actionContact()
    {
        $this->layout = 'journal';

        return $this->render('contact',
            [
            ]
        );
    }
}
