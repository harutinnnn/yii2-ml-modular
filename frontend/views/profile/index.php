<?php

use common\components\I18n;
use common\models\TranslationModel;

$this->params['customHeader'] = '//partial/dynamic-header';
$nameInitials =
        substr(trim($additional->first_name ?? ''), 0, 1) .
        substr(trim($additional->last_name ?? ''), 0, 1);
$name = ($additional->first_name ?? '') . ' ' . ($additional->last_name ?? '');
$teacher_academic_degree = $additional->teacher_academic_degree ?? '';


//TODO have many teacher info which need Verify
?>

<main>

    <nav class="inner-subnav profile-tabs" aria-label="<?= I18n::translate('lcturer_Information') ?>">
        <div class="wrap" role="tablist">
            <button id="tab-bio" role="tab" aria-controls="bio-panel" aria-selected="true" tabindex="0">
                <?= I18n::translate('basic_Information') ?>
            </button>
            <button id="tab-research" role="tab" aria-controls="research-panel" aria-selected="false" tabindex="-1">
                <?= I18n::translate('scientific_activity') ?>
            </button>
        </div>
    </nav>
    <div id="bio-panel" role="tabpanel" aria-labelledby="tab-bio">
        <section class="inner-section">
            <div class="wrap profile-hero">
                <div aria-label="Դասախոսի լուսանկարի placeholder" class="profile-placeholder teacher-photo" style="background-image: url(<?= $user->image ?>)">
                    <div class="initials"><?= $nameInitials ?></div>
                    <div class="credential"><?= $teacher_academic_degree ?> · Տ.գ.դ.</div>
                    <div class="placeholder-name"><?= $name ?></div>
                </div>
                <div>
                    <div class="eyebrow red"><?= $teacher_academic_degree ?></div>
                    <h2 class="display-inner"><?= $name ?></h2>
                    <div class="profile-meta">
                        <span class="tag"><?= TranslationModel::getTranslation($chair, Yii::$app->globalData->lang) ?></span>
                        <span class="tag">Տ.գ.դ.</span>
                        <span class="tag">Ռազմավարական կառավարում</span>
                    </div>
                    <div class="body-copy" id="bio">
                        <p>Ակադեմիական և մասնագիտական գործունեությունը կենտրոնացած է
                            ռազմավարական կառավարման, կազմակերպական զարգացման և նորարարության վրա։</p>
                    </div>
                    <div class="facts-list">
                        <div>
                            <strong><?= I18n::translate('email') ?></strong>
                            <span><?= $user->contact_email ?></span>
                        </div>
                        <div>
                            <strong><?= I18n::translate('consultation') ?></strong>
                            <span>Երեքշաբթի 15:00–17:00</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="inner-section compact" id="">
            <div class="wrap"><h2 class="display-inner"><?= I18n::translate('professional_information') ?></h2>
                <dl class="cv-details" data-public-cv>
                    <div>
                        <dt><?= I18n::translate('education') ?></dt>
                        <dd>Տնտեսագիտական գիտությունների դոկտոր</dd>
                    </div>
                    <div>
                        <dt><?= I18n::translate('work_experience_and_years_of_service') ?></dt>
                        <dd>
                            <?= $additional->teacher_work_experience ?? I18n::translate('նot _filled_in') ?>
                        </dd>
                    </div>
                    <div>
                        <dt><?= I18n::translate('language_proficiency') ?></dt>
                        <dd>
                            <?= $additional->teacher_language_proficiency ?? I18n::translate('նot _filled_in') ?>
                        </dd>
                    </div>
                    <div>
                        <dt><?= I18n::translate('certificates') ?></dt>
                        <dd>
                            <?= $additional->teacher_certificates ?? I18n::translate('նot _filled_in') ?>
                        </dd>
                    </div>
                    <div>
                        <dt><?= I18n::translate('subjects_taught') ?></dt>
                        <dd>
                            <?= $additional->teacher_subjects_taught ?? I18n::translate('նot _filled_in') ?>
                        </dd>
                    </div>
                </dl>
            </div>
        </section>
    </div>

    <div id="research-panel" role="tabpanel" aria-labelledby="tab-research" hidden>
        <section class="inner-section compact" id="">
            <div class="wrap">
                <h2 class="display-inner"><?= I18n::translate('scientific_activity') ?></h2>
                <p><?= I18n::translate('teacher_profile_scientific_activity_text') ?></p>
                <h3><?= I18n::translate('articles_and_books') ?></h3>
                <ul class="publication-list">
                    <?php if (isset($articlesAndBooksRequests) && !empty($articlesAndBooksRequests)): ?>
                        <?php foreach ($articlesAndBooksRequests as $articlesAndBooksRequest): ?>
                            <li>
                                <h4>
                                    <?= $articlesAndBooksRequest->title ?>
                                </h4>
                                <p>
                                    <?= $articlesAndBooksRequest->authors ?> ·
                                    <?= $additional->first_name . ' ' . $additional->last_name ?> ·
                                    <?= $articlesAndBooksRequest->publication_year ?>
                                </p>
                                <?php if (isset($articlesAndBooksRequest->doi) && strlen(trim($articlesAndBooksRequest->doi))): ?>
                                    <p>
                                        <?= $articlesAndBooksRequest->doi ?>
                                    </p>
                                <?php endif; ?>
                                <?php if (isset($articlesAndBooksRequest->publication_link) && strlen(trim($articlesAndBooksRequest->publication_link))): ?>
                                    <a href="<?= $articlesAndBooksRequest->publication_link ?>" target="_blank">
                                        <?= I18n::translate('url') ?>
                                    </a>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </ul>
            </div>
        </section>
    </div>
</main>