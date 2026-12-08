<?php

use common\components\I18n;
use common\models\TranslationModel;

$content = $this->context->pageData['content'];

?>
<nav class="inner-subnav">
    <div class="wrap">
        <a href="program-detail.html">Ծրագրի մասին</a>
        <a href="#curriculum"><?= I18n::translate('curriculum') ?></a>
        <a href="program-detail.html">Ընդունելություն</a>
        <a href="program-detail.html">Կարիերա</a>
    </div>
</nav>

<section class="inner-section">
    <div class="wrap">
        <div class="program-hero-box">
            <div class="eyebrow red"><?= TranslationModel::getTranslation($level, Yii::$app->globalData->lang) ?></div>
            <h2 class="display-inner"><?= TranslationModel::getTranslation($program, Yii::$app->globalData->lang) ?></h2>
            <div class="body-copy">
                <?= TranslationModel::getTranslation($program, Yii::$app->globalData->lang, 'desc') ?>
            </div>
            <div class="program-meta">
                <div>
                    <span class="meta-label"><?= I18n::translate('duration') ?></span><b><?= $program->duration_by_year ?> <?= mb_strtolower(I18n::translate('year')) ?></b>
                </div>
                <div>
                    <span class="meta-label"><?= I18n::translate('qualification') ?></span>
                    <b><?= TranslationModel::getTranslation($level, Yii::$app->globalData->lang) ?></b>
                </div>
                <div>
                    <span class="meta-label"><?= I18n::translate('learning') ?></span>
                    <b>
                        <?= !$program->is_remote ? I18n::translate('in_person') : I18n::translate('part_time_education') ?>
                    </b>
                </div>
                <div>
                    <span class="meta-label"><?= I18n::translate('language') ?></span>
                    <b><?= strtoupper(implode(' / ', explode(',', $program->languages))) ?></b>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (isset($content) && !empty($content)): ?>
    <section class="rich-photo-section">
        <div class="wrap">
            <div class="photo-feature-split">
                <div class="visual"><img src="<?= $content->image ?? null ?>" alt="ՀՊՏՀ ուսանողներ"></div>
                <div class="photo-feature-copy">
                    <div class="eyebrow red"><?= I18n::translate('educational_environment') ?></div>
                    <h2><?= $content->getTranslation(Yii::$app->globalData->lang)->title ?></h2>
                    <?= $content->getTranslation(Yii::$app->globalData->lang)->text ?>
                    <a class="btn-red" href="education.html"><?= I18n::translate('view_educational_programs') ?> →</a>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>


<section class="inner-section white" id="curriculum">
    <div class="wrap inner-grid-2">
        <div>
            <div class="eyebrow red"><?= I18n::translate('curriculum') ?></div>
            <h2 class="display-inner"><?= I18n::translate('what_yo_will_study') ?></h2>
            <div class="accordion">
                <?php if (isset($plans) && !empty($plans)): ?>
                    <?php foreach ($plans as $i => $plan): ?>
                        <details <?= !$i ? 'open' : '' ?>>
                            <summary><?= $plan->getTranslation(Yii::$app->globalData->lang)->title ?></summary>
                            <div class="answer">
                                <?= $plan->getTranslation(Yii::$app->globalData->lang)->text ?>
                            </div>
                        </details>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>
        <aside>
            <div class="meta-label"><?= I18n::translate('application') ?></div>
            <h3 style="font-family:Georgia,serif;font-size:30px">
                <?= I18n::translate('ready_to_apply') ?>
            </h3>
            <p class="body-copy">
                <?= I18n::translate('ready_to_apply_text') ?>
            </p>
            <a class="btn-red"
               href="/<?= Yii::$app->globalData->lang ?>/online-application"><?= I18n::translate('admission') ?>
                →</a>
        </aside>
    </div>
</section>