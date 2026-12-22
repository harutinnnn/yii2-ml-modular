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

$name = false;
if (isset($formData->first_name)) {
    $name = $formData->first_name;
}
if (isset($formData->last_name)) {
    $name .= (' ' . $formData->last_name);
}

if (!$name && isset($formData->name)) {
    $name = $formData->name;
}


$body = I18n::findReplace($body, [
        '{{first_name}}' => $name,
        '{{event_name}}' => TranslationModel::getTranslation($event, Yii::$app->globalData->lang),
        '{{event_date}}' => $event->date,
        '{{event_time}}' => $event->time,
        '{{event_location}}' => TranslationModel::getTranslation($event, Yii::$app->globalData->lang, 'place'),
        '{{contact_email}}' => '-',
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