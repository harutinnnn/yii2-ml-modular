<?php

namespace frontend\controllers;


use common\components\I18n;
use common\components\StatusList;
use common\components\UserRoles;
use common\models\CentersAndLaboratories;
use common\models\ChairEducationProgrammLcp;
use common\models\Chairs;
use common\models\DocumentCategories;
use common\models\DocumentCategoriesMl;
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
            ->where(['type' => Statute::TYPE_PROCUREMENT, 'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();

        if ($year) {

            $query = Statute::find()
                ->where(['type' => Statute::TYPE_PROCUREMENT, 'year' => $year, 'status' => StatusList::STATUS_PUBLISHED])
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
            ->where(['type' => Statute::TYPE_JOB_VACANCIES, 'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();

        if ($year) {

            $query = Statute::find()
                ->where(['type' => Statute::TYPE_JOB_VACANCIES, 'year' => $year, 'status' => StatusList::STATUS_PUBLISHED])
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
            ->where(['type' => Statute::TYPE_STATUTE, 'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['year' => SORT_DESC])
            ->groupBy(['year'])->all();


        $query = Statute::find()
            ->where(['type' => Statute::TYPE_STATUTE, 'status' => StatusList::STATUS_PUBLISHED])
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

    public function actionInternalSettings()
    {

        $query = Statute::find()
            ->where(['type' => Statute::TYPE_INTERNATIONAL_ACCREDITATION, 'status' => StatusList::STATUS_PUBLISHED])
            ->orderBy(['created_at' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => Statute::PER_PAGE,
                'pageSizeParam' => false,
                'forcePageParam' => false,
            ],
        ]);

        return $this->render('internal-settings',
            [
                'items' => $dataProvider->getModels(),
                'pagination' => $dataProvider->pagination
            ]
        );
    }

    public function actionReports($category = null)
    {


        $parent = null;

        $items = [];
        $query = Statute::find()
            ->where(
                [
                    'type' => Statute::TYPE_REPORTS,
                    'status' => StatusList::STATUS_PUBLISHED,

                ]
            );

        if ($category) {
            $query->andWhere([
                'p_id' => intval($category),
            ]);


            $parent = Statute::find()->where(['id' => intval($category)])->one();
        } else {
            $query->andWhere([
                'p_id' => null,
            ]);
        }

        $tmpItems = $query->all();

        foreach ($tmpItems as $item) {

            $items[] = [
                'item' => $item,
                'hasNodes' => !empty($item->nodes),
            ];

        }


        return $this->render('reports',
            [
                'items' => $items,
                'parent' => $parent
            ]
        );


    }

    public function actionReportsTmp($category = null)
    {


        $categoryIds = Statute::find()
            ->select('category_id')
            ->where(['type' => Statute::TYPE_REPORTS, 'status' => StatusList::STATUS_PUBLISHED])
            ->groupBy(['category_id'])->all();
        $categoryIds = Arrayhelper::getColumn($categoryIds, 'category_id');

        $categories = [];
        if ($categoryIds) {
            $categories = DocumentCategories::find()->where([
                'in', 'id', $categoryIds
            ])->all();
        }


        if ($category) {

            $query = Statute::find()
                ->innerJoin(
                    DocumentCategories::tableName(),
                    Statute::tableName() . '.category_id = ' . DocumentCategories::tableName() . '.id'
                )
                ->innerJoin(
                    DocumentCategoriesMl::tableName(),
                    DocumentCategories::tableName() . '.id = ' . DocumentCategoriesMl::tableName() . '.parent_id'
                )
                ->where(
                    [
                        'type' => Statute::TYPE_REPORTS,
                        DocumentCategoriesMl::tableName() . '.slug' => $category, Statute::tableName() . '.status' => StatusList::STATUS_PUBLISHED
                    ]
                )
                ->orderBy([Statute::tableName() . '.created_at' => SORT_DESC]);

            $dataProvider = new ActiveDataProvider([
                'query' => $query,
                'pagination' => [
                    'pageSize' => Statute::PER_PAGE,
                    'pageSizeParam' => false,
                    'forcePageParam' => false,
                ],
            ]);

            return $this->render('reports',
                [
                    'items' => $dataProvider->getModels(),
                    'pagination' => $dataProvider->pagination,
                    'categories' => $categories,
                ]
            );

        } else {


            return $this->render('reports-categories',
                [
                    'categories' => $categories,
                ]
            );
        }
    }
}
