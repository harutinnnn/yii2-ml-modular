<?php

/** @var yii\web\View $this */
/** @var backend\modules\university\models\CentersAndLaboratoriesForm $model */

$this->title = 'Update Center/Laboratory item #' . $model->centers_and_laboratories?->id;
$this->params['breadcrumbs'][] = ['label' => 'Center/Laboratory item', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?= $this->render('_form', ['model' => $model]) ?>
