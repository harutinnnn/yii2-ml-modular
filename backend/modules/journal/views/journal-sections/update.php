<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var backend\modules\journal\models\JournalSectionsForm $model */

$this->title = \Yii::t('app', 'Update Journal Sections: ') . $model->journalSections->id;
$this->params['breadcrumbs'][] = ['label' => \Yii::t('app', 'Journal Sections'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->journalSections    ->id, 'url' => ['view', 'id' => $model->journalSections->id]];
$this->params['breadcrumbs'][] = \Yii::t('app', 'Update');
?>

<?= $this->render('_form', [
    'model' => $model,
    'journals' => $journals ?? []
]) ?>
