<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\PageBlockItem;
use common\models\Subdivisions;
use common\models\TranslationModel;
use frontend\models\ContactForm;
use Yii;

/**
 * Site controller
 */
class ContactController extends MyController
{

    /**
     * Displays homepage.
     *
     * @return mixed
     */
    public function actionIndex()
    {


        $model = new ContactForm();

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {

            if ($model->sendEmail($model->email)) {

                Yii::$app->session->setFlash('contact_email_successfully_sent', \common\components\I18n::translate('contact_email_successfully_sent'));
            }

            return $this->refresh();
        }
//        dd($model->errors);


        $subdivisions = Subdivisions::find()->orderBy(['pos' => SORT_ASC])->all();


        return $this->render('index',
            [
                'subdivisions' => $subdivisions,
                'model' => $model,
            ]
        );
    }

}
