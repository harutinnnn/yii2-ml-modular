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
use common\models\PageBlockItem;
use common\models\Statute;
use common\models\TranslationModel;
use common\models\UniversityStructure;
use common\models\User;
use Yii;
use yii\data\ActiveDataProvider;

/**
 * Site controller
 */
class UniversityStudentController extends MyController
{
    public function actionStudentLife()
    {

        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;


        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }


        return $this->render('student-life',
            [
                'pageBlockItems' => $pageBlockItems
            ]
        );
    }

}
