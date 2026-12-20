<?php

use common\components\I18n;
use common\models\TranslationModel;

/** @var yii\web\View $this */
/** @var frontend\models\EventUserRegistration $model */
/** @var common\models\EmailContent $emailContent */

$body = TranslationModel::getTranslation($emailContent, Yii::$app->globalData->lang, 'text');

if (isset($waiting) && $waiting) {
    $body = '<p><strong>' . I18n::translate('event_waiting_status_text') . '</strong></p>' . ' ' . $body;
}

$body = I18n::findReplace($body, [
        '{{first_name}}' => $model->first_name . ' ' . $model->last_name,
        '{{event_name}}' => TranslationModel::getTranslation($event, Yii::$app->globalData->lang),
        '{{event_date}}' => $event->date,
        '{{event_time}}' => $event->time,
        '{{event_location}}' => TranslationModel::getTranslation($event, Yii::$app->globalData->lang, 'place'),
]);


?>

<table width="100%" style="width:100%;max-width:600px;background-color:#faf8f3;">
    <tbody>
    <tr>
        <td style="padding: 20px 30px">
            <?= $body ?>
        </td>
    </tr>
    </tbody>
</table>