<?php

/** @var yii\web\View $this */
/** @var common\models\JournalContactSubmitions $model */
use common\models\JournalArticles;

?>
<table width="100%" style="width:100%;max-width:600px;background-color:#faf8f3;">
    <tbody>
    <tr>
        <td style="padding: 20px 30px">

            Dear <?= $model->full_name ?>, submited article "<?= $model->article_title ?>" status changed by
            <strong><?= JournalArticles::getStatusLabelStatic($model->status) ?></strong>.
            Best regards, ASUE
        </td>
    </tr>
    </tbody>
</table>