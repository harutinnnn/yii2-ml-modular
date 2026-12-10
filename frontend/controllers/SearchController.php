<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\PageBlockItem;
use common\models\TranslationModel;
use frontend\models\AdvancedSearchForm;
use Yii;

/**
 * Site controller
 */
class SearchController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {

        $searchData = [];
        $advancedSearchForm = new AdvancedSearchForm();

        if ($advancedSearchForm->load(Yii::$app->request->post()) && $advancedSearchForm->validate()) {

            $searchData = $advancedSearchForm->search();

        }

        $total = array_sum(array_map('count', $searchData));


        return $this->render('search',
            [
                'model' => $advancedSearchForm,
                'searchData' => $searchData,
                'total' => $total,
            ]
        );
    }
}
