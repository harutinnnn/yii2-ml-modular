<?php

namespace frontend\controllers;

use common\helpers\I18n;
use common\models\PageBlockItem;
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
            if ($model->sendEmail(Yii::$app->params['adminEmail'])) {
                Yii::$app->session->setFlash('success', 'Thank you for contacting us. We will respond to you as soon as possible.');
            } else {
                Yii::$app->session->setFlash('error', 'There was an error sending your message.');
            }

            return $this->refresh();
        }

        return $this->render('index',
            [

            ]
        );
    }

}
