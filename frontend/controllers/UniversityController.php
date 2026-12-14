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
class UniversityController extends MyController
{


    public function actionFaculties()
    {

        $menuObj = $this->pageData['menuObj'] ?? null;

        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($menuObj, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('preTitle', I18n::translate('structure'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($menuObj, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('afterTitle', TranslationModel::getTranslation($menuObj, Yii::$app->globalData->lang, 'description'));
        Yii::$app->globalData->setPageData('headerImage', $menuObj->header_image ?? '-');


        $this->layout = 'university';


        $educationLevelId = Yii::$app->request->get('education_level');

        if (intval($educationLevelId)) {

            $faculties = Faculties::find()
                ->innerJoin('faculty_education_levels_lcp fed', 'faculties.id = fed.faculty_id')
                ->where(['status' => StatusList::STATUS_PUBLISHED, 'fed.education_level_id' => intval($educationLevelId)])
                ->orderBy(['pos' => SORT_ASC])->all();
        } else {

            $faculties = Faculties::find()->where(['status' => StatusList::STATUS_PUBLISHED])->orderBy(['pos' => SORT_ASC])->all();
        }


        $educationLevels = EducationLevels::find()->where(['as_edu_level' => StatusList::STATUS_PUBLISHED])->orderBy(['pos' => SORT_ASC])->all();


        return $this->render('faculties',
            [
                'faculties' => $faculties,
                'educationLevels' => $educationLevels,
                'educationLevelId' => $educationLevelId,
                'sideMenuList' => $this->pageData['sideMenuList'],
            ]
        );
    }

    public function actionFacultyView($id)
    {
        $this->layout = 'university';

        $faculty = Faculties::findOne(intval($id));

        $menuObj = $this->pageData['menuObj'] ?? null;


        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($faculty, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('preTitle', I18n::translate('faculties'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($faculty, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('afterTitle', TranslationModel::getTranslation($faculty, Yii::$app->globalData->lang, 'text'));
        Yii::$app->globalData->setPageData('headerImage', $menuObj->header_image ?? '-');


        $chairIds = [];

        $chairs = Chairs::find()->where(['faculty_id' => intval($id)])->orderBy(['pos' => SORT_ASC])->all();
        if (!empty($chairs)) {
            $chairIds = ArrayHelper::getColumn($chairs, 'id');
        }


        $educationalPrograms = ChairEducationProgrammLcp::find()
            ->where(["IN", 'chair_id', $chairIds])->all();


        $dekan = User::findOne($faculty->dekan);
        $sub_dekan = User::findOne($faculty->sub_dekan);

        return $this->render('faculty-view',
            [
                'sideMenuList' => $this->pageData['sideMenuList'],
                'faculty' => $faculty,
                "chairs" => $chairs,
                'educationalPrograms' => $educationalPrograms,
                'dekan' => $dekan,
                'sub_dekan' => $sub_dekan,
            ]
        );
    }

    public function actionChairs()
    {

        $chairs = Chairs::find()->orderBy(['pos' => SORT_ASC])->all();

        return $this->render('chairs',
            [
                'chairs' => $chairs
            ]
        );
    }

    public function actionChair($id)
    {

        $this->layout = 'university';

        $chair = Chairs::findOne(intval($id));

        Yii::$app->globalData->setPageData('bread', TranslationModel::getTranslation($chair, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('preTitle', I18n::translate('department'));
        Yii::$app->globalData->setPageData('pageTitle', TranslationModel::getTranslation($chair, Yii::$app->globalData->lang));
        Yii::$app->globalData->setPageData('afterTitle', TranslationModel::getTranslation($chair, Yii::$app->globalData->lang, 'text'));
        Yii::$app->globalData->setPageData('headerImage', $chair->image);


        $educationalPrograms = ChairEducationProgrammLcp::find()
            ->where(['chair_id' => $chair->id])->all();


        return $this->render('chair',
            [
                'sideMenuList' => $this->getSubMenuList(Menu::find()->where(['url' => 'chairs'])->one()),
                "chair" => $chair,
                "staff" => $chair->chairStaff,
                'educationalPrograms' => $educationalPrograms
            ]
        );
    }

    public function actionAdministrativeManagement()
    {

        $staff = User::find()
            ->innerJoin('auth_assignment aa', 'aa.user_id = user.id')
            ->where(['aa.item_name' => UserRoles::ADMINISTRATIVE_STAFF, 'user.is_teacher' => 0])
            ->all();

        return $this->render('administrative',
            [
                'staff' => $staff,
                'sideMenuList' => $this->pageData['sideMenuList'] ?? [],
            ]
        );
    }

    public function actionUniversityStructure()
    {

        $universityStructure = UniversityStructure::find()->orderBy(['pos' => SORT_ASC])->all();


        return $this->render('university-structure',
            [
                'universityStructure' => $universityStructure
            ]
        );
    }

    public function actionCentersAndLaboratories()
    {

        $centersAndLaboratories = CentersAndLaboratories::find()->orderBy(['pos' => SORT_ASC])->all();

        return $this->render('centers-and-laboratories',
            [
                'centersAndLaboratories' => $centersAndLaboratories
            ]
        );
    }

    public function actionAdministrativeUnits()
    {

        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }


        return $this->render('administrative-units',
            [
                'pageBlockItems' => $pageBlockItems
            ]
        );
    }

    public function actionBranches()
    {

        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }


        return $this->render('branches',
            [
                'pageBlockItems' => $pageBlockItems
            ]
        );
    }


    public function actionDocuments($documentType = null)
    {


        $type = Statute::checkSlugType($documentType);
        if (!$type) {
            return $this->redirect('/' . Yii::$app->globalData->lang);
        }

        $query = Statute::find()
            ->where(['type' => $type])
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
                'statutes' => $dataProvider->getModels(),
                'pagination' => $dataProvider->pagination,
            ]
        );
    }
}
