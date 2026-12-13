<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var frontend\models\JournalContactForm $model */

?>
<table width="100%" style="width:100%;max-width:600px;background-color:#faf8f3;">
    <tbody>
    <tr>
        <td style="padding: 20px 30px">

            Dear <?php $model->full_name ?>, we have received your email. You will be notified via email once your
            request has been reviewed and further action has been taken.
            Best regards, ASUE

        </td>
    </tr>
    </tbody>
</table>