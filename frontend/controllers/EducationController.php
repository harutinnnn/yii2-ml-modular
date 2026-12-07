<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\EducationalPrograms;
use common\models\EducationLevels;
use common\models\EducationPlan;
use common\models\Language;
use common\models\Menu;
use common\models\PageBlockItem;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

/**
 * Site controller
 */
class EducationController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionAllPrograms()
    {


        $educationLevels = EducationLevels::find()->where(['as_edu_level' => 1])->orderBy(['pos' => SORT_ASC])->all();
        $mIds = ArrayHelper::getColumn($educationLevels, 'm_id');
        $levelAttachedMenus = [];

        if (!empty($mIds)) {
            $levelAttachedMenus = ArrayHelper::map(Menu::find()->where(['in', 'id', $mIds])->all(), 'id', function ($model) {
                return $model;
            });
        }

        $continuingEducationPrograms = EducationalPrograms::find()->where(['continuing_education' => 1])->limit(3)->all();

        return $this->render('all-programs',
            [
                'educationLevels' => ArrayHelper::map($educationLevels, 'id', static fn($model) => $model),
                'levelAttachedMenus' => $levelAttachedMenus,
                'continuingEducationPrograms' => $continuingEducationPrograms
            ]);
    }


    public function actionBachelorsPrograms()
    {
        $langs = ArrayHelper::map(Language::find()->all(), 'code', 'name');

        $programs = [];

        $menuId = $this->pageData['menuObj']->id ?? null;

        $level = EducationLevels::find()->where(['m_id' => $menuId])->one();
        if (isset($level->id)) {
            $programs = EducationalPrograms::find()->where(['education_level' => $level->id, 'continuing_education' => 0])->all();
        }

        return $this->render('bachelors-programs',
            [
                'programs' => $programs,
                'level' => $level,
                'langs' => $langs
            ]
        );
    }

    public function actionMastersPrograms()
    {
        $langs = ArrayHelper::map(Language::find()->all(), 'code', 'name');

        $programs = [];

        $menuId = $this->pageData['menuObj']->id ?? null;

        $level = EducationLevels::find()->where(['m_id' => $menuId])->one();
        if (isset($level->id)) {
            $programs = EducationalPrograms::find()->where(['education_level' => $level->id, 'continuing_education' => 0])->all();
        }

        return $this->render('bachelors-programs',
            [
                'programs' => $programs,
                'level' => $level,
                'langs' => $langs
            ]
        );
    }

    public function actionPhdPrograms()
    {
        $langs = ArrayHelper::map(Language::find()->all(), 'code', 'name');

        $programs = [];

        $menuId = $this->pageData['menuObj']->id ?? null;

        $level = EducationLevels::find()->where(['m_id' => $menuId])->one();
        if (isset($level->id)) {
            $programs = EducationalPrograms::find()->where(['education_level' => $level->id, 'continuing_education' => 0])->all();
        }

        return $this->render('bachelors-programs',
            [
                'programs' => $programs,
                'level' => $level,
                'langs' => $langs
            ]
        );
    }

    public function actionProgram(int $id, $controller)
    {

        $program = EducationalPrograms::findOne($id);
        if (empty($program)) {
            throw new  NotFoundHttpException();
        }
        $plans = EducationPlan::find()->where(['educational_program_id' => $id])->orderBy(['pos' => SORT_ASC])->all();

        $this->pageData['menuObj'] = $program;

        $this->pageData['plans'] = $plans;

        $this->view->params['headerImage'] = $program->getTranslation(Yii::$app->globalData->lang)->img;

        return $this->render('program',
            [
                'program' => $program,
                'plans' => $plans,
                'level' => EducationLevels::find()->where(['id' => $program->education_level])->one()
            ]
        );
    }

    public function actionEducationPrograms()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $id = Yii::$app->request->get('id');

        $programms = ArrayHelper::map(EducationalPrograms::find()->where(['education_level' => intval($id)])->all(), 'id', function ($model) {
            return $model->getTranslation(Yii::$app->globalData->lang)->title;
        });

        return $programms;
    }


    public function actionTeachers()
    {


        return $this->render('teachers',
            [
            ]
        );
    }


    public function actionVideoLectures()
    {
        $pageBlock = $this->pageData['menuObj']->pageBlock ?? null;

        $pageBlockItems = [];
        if (!empty($pageBlock)) {
            $pageBlockItems = PageBlockItem::find()->where(['page_block_id' => $pageBlock->id])->orderBy(['pos' => SORT_ASC])->all();
        }


        return $this->render('video-lectures',
            [
                'pageBlockItems' => $pageBlockItems
            ]
        );
    }


}
