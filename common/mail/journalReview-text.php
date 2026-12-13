<?php

/** @var yii\web\View $this */

/** @var common\models\JournalContactSubmitions $model */

use common\models\JournalArticles;


?>
Dear <?= $model->full_name ?>, submited article "<?= $model->article_title ?>" status changed by
<?= JournalArticles::getStatusLabelStatic($model->status) ?>.
Best regards, ASUE