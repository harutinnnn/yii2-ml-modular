<?php

namespace frontend\controllers;


use common\components\I18n;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\CentersAndLaboratories;
use common\models\ChairEducationProgrammLcp;
use common\models\Chairs;
use common\models\EducationLevels;
use common\models\Faculties;
use common\models\Menu;
use common\models\PageBlockItem;
use common\models\Statute;
use common\models\TranslationModel;
use common\models\UniversityStructure;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;

/**
 * Site controller
 */
class DocumentsController extends MyController
{


    public function actionContactProcurement($year = null)
    {

        $years = Statute::find()
            ->select('year')
            ->where(['type' => Statute::TYPE_PROCUREMENT,'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();

        if ($year) {

            $query = Statute::find()
                ->where(['type' => Statute::TYPE_PROCUREMENT,'year' => $year,'status' => StatusList::STATUS_PUBLISHED])
                ->orderBy(['created_at' => SORT_DESC]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => Statute::PER_PAGE,
                    'pageSizeParam' => false,
                    'forcePageParam' => false,
                ],
            ]);

            return $this->render('contact-procurement',
                [
                    'items' => $dataProvider->getModels(),
                    'pagination' => $dataProvider->pagination,
                    'years' => Arrayhelper::getColumn($years, 'year'),
                ]
            );

        } else {




            return $this->render('contact-procurement-years',
                [
                    'years' => Arrayhelper::getColumn($years, 'year'),
                ]
            );
        }


    }

    public function actionJobs($year = null)
    {

        $years = Statute::find()
            ->select('year')
            ->where(['type' => Statute::TYPE_JOB_VACANCIES,'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();

        if ($year) {

            $query = Statute::find()
                ->where(['type' => Statute::TYPE_JOB_VACANCIES,'year' => $year,'status' => StatusList::STATUS_PUBLISHED])
                ->orderBy(['created_at' => SORT_DESC]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => Statute::PER_PAGE,
                    'pageSizeParam' => false,
                    'forcePageParam' => false,
                ],
            ]);

            return $this->render('jobs',
                [
                    'items' => $dataProvider->getModels(),
                    'pagination' => $dataProvider->pagination,
                    'years' => Arrayhelper::getColumn($years, 'year'),
                ]
            );

        } else {




            return $this->render('jobs-years',
                [
                    'years' => Arrayhelper::getColumn($years, 'year'),
                ]
            );
        }
    }
    public function actionStatute()
    {

        $years = Statute::find()
            ->select('year')
            ->where(['type' => Statute::TYPE_STATUTE,'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();



            $query = Statute::find()
                ->where(['type' => Statute::TYPE_STATUTE,'status' => StatusList::STATUS_PUBLISHED])
                ->orderBy(['created_at' => SORT_DESC]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => Statute::PER_PAGE,
                    'pageSizeParam' => false,
                    'forcePageParam' => false,
                ],
            ]);

            return $this->render('statute',
                [
                    'items' => $dataProvider->getModels(),
                    'pagination' => $dataProvider->pagination,
                    'years' => Arrayhelper::getColumn($years, 'year'),
                ]
            );


    }
}
