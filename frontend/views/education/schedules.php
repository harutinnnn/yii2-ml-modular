<?php

use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;
use yii\helpers\Html;

?>
<section class="inner-section compact" id="">
    <div class="wrap"><h2 class="display-inner"><?= I18n::translate('find_the_schedule') ?></h2>
        <div data-schedule-kind="class">
            <form class="schedule-filters form-grid" id="schedule-filter-form">


                <label class="field">
                    <?= I18n::translate('education_level') ?>
                    <?= Html::dropDownList('level', Yii::$app->request->get('level'), $educationLevels ?? [], [
                            'prompt' => I18n::translate('all'),
                            'id' => 'level'
                    ]) ?>
                </label>


                <label class="field">
                    <?= I18n::translate('faculties') ?>
                    <?= Html::dropDownList('faculty-list', Yii::$app->request->get('faculty-list'), $facultiesList ?? [], [
                            'prompt' => I18n::translate('all'),
                            'id' => 'faculty-list'
                    ]) ?>
                </label>

                <label class="field">
                    <?= I18n::translate('group') ?>
                    <input name="group" type="search" id="group" placeholder="Օրինակ՝ K-301">
                </label>

            </form>
            <p role="status" data-schedule-count></p>
            <div class="table-wrap" data-schedule-results></div>
        </div>

        <?php

        if (isset($schedules) && !empty($schedules)): ?>
            <?php foreach ($schedules as $i => $schedule): ?>


                <a class="list-row" href="<?= $schedule->file ?>" target="_blank">
                    <div class="date"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                    <div>
                        <h3><?= TranslationModel::getTranslation($schedule, Yii::$app->globalData->lang) ?></h3>
                        <p>
                            <?= I18n::translate('course') . ' ' . $schedule->course ?> ·
                            <?= $schedule->year; ?>
                            <?= $facultiesList[$schedule->faculty_id] ?> · <?= $chairs[$schedule->chair_id] ?>
                        </p>
                    </div>
                    <span class="arrow">→</span>
                </a>

            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<section class="inner-section compact" id="">
    <div class="wrap">
        <h2 class="display-inner">Ժամանակացույցերի կառավարում</h2>
        <a href="admin-login.html?next=schedule-upload.html" class="btn-outline">
            Աշխատակցի մուտք՝ վերբեռնման համար →
        </a>
    </div>
</section>

<?php

$this->registerJs(<<<JS

    
    $('#level').change(function (){
            $('#schedule-filter-form').submit();
    })    
    $('#faculty-list').change(function (){
            $('#schedule-filter-form').submit();
    })
    
    
JS, \yii\web\View::POS_END);
?>

