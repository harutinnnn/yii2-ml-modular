<?php

use common\components\I18n;
use common\models\TranslationModel;

/** @var yii\web\View $this */
/** @var common\models\ArticlesAndBooksRequests $model */
/** @var common\models\EmailContent $emailContent */
/** @var common\models\UserAdditionalData $user */

$body = TranslationModel::getTranslation($emailContent, Yii::$app->globalData->lang, 'text');

$body = I18n::findReplace($body, [
        '{{full_name}}' => $user->first_name . ' ' . $user->last_name,
        '{{title}}' => $model->title,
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