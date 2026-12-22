<?php

namespace console\controllers;

use common\components\StatusList;
use common\models\EventMemberRegistrations;
use common\models\EventRegistrations;
use common\models\Events;
use frontend\models\EventUserRegistration;
use Yii;
use yii\console\Controller;

class EventController extends Controller
{
    public function actionInit()
    {


        $this->event24Hours();
        $this->eventOneHours();

        echo "Done\n";
    }

    private function event24Hours()
    {
        $events = Events::find()
            ->where(new \yii\db\Expression(
                'TIMESTAMP(`date`, `time`) BETWEEN NOW()
        AND DATE_ADD(NOW(), INTERVAL 24 HOUR)'
            ))->andWhere([
                'past_24_hour' => StatusList::STATUS_DELETED
            ])
            ->all();


        try {

            if (!empty($events)) {
                foreach ($events as $event) {

                    $eventApplicants = EventRegistrations::find()
                        ->where(['event_id' => $event->id, 'status' => StatusList::STATUS_PUBLISHED])->all();

                    foreach ($eventApplicants as $eventApplicant) {


                        $applicantFormData = $eventApplicant->eventRegitrationFormDatas ?? null;

                        //TODO send email message left 24 hout

                        dump($eventApplicant);

                    }
                    $event->past_24_hour = StatusList::STATUS_PUBLISHED;
                    $event->save();
                }
            }


        } catch (\Exception $e) {
            print_r($e->getMessage());
        }

    }

    private function eventOneHours()
    {


        $events = Events::find()
            ->where(new \yii\db\Expression(
                'TIMESTAMP(`date`, `time`) BETWEEN NOW()
        AND DATE_ADD(NOW(), INTERVAL 1 HOUR)'
            ))->andWhere([
                'past_1_hour' => StatusList::STATUS_DELETED
            ])
            ->all();

        try {

            if (!empty($events)) {
                foreach ($events as $event) {

                    $eventApplicants = EventRegistrations::find()
                        ->where(['event_id' => $event->id, 'status' => StatusList::STATUS_PUBLISHED])->all();

                    foreach ($eventApplicants as $eventApplicant) {

                        $applicantFormData = $eventApplicant->eventRegitrationFormDatas ?? null;

                        //TODO send email message left 1 hour

                        dump($eventApplicant);

                    }
                    $event->past_1_hour = StatusList::STATUS_PUBLISHED;
                    $event->save();
                }
            }


        } catch (\Exception $e) {
            print_r($e->getMessage());
        }
    }
}