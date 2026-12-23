<?php

use common\components\DateHelper;
use common\components\I18n;
use common\components\NumberHelper;
use common\models\TranslationModel;

?>
<section class="stats-red">
    <div><b><?= $facultiesCount ?? '-' ?></b><span><?= I18n::translate('faculty') ?></span></div>
    <div><b><?= $chairCount ?? '-' ?></b><span><?= I18n::translate('chair_and_professional_direction') ?></span></div>
    <div>
        <b><?= Yii::$app->globalData->settings['educational_program'] ?></b>
        <span><?= I18n::translate('educational_program') ?></span>
    </div>
    <div>
        <b><?= Yii::$app->globalData->settings['student_and_researcher'] ?></b>
        <span><?= I18n::translate('student_and_researcher') ?></span>
    </div>
</section>

<section class="section o1-intro" id="about">
    <div class="wrap o1-intro-layout reveal">
        <div>
            <div class="kicker" style="color:var(--red)">
                <?= I18n::translate('asue_today') ?>
            </div>
            <h2 class="big-quote">
                <?= I18n::translate('asue_today_title') ?>
            </h2>
        </div>
        <div class="o1-intro-copy">
            <?= I18n::translatePlural('asue_today_text', Yii::$app->globalData->lang) ?>

            <a class="link-arrow" href="/<?= Yii::$app->globalData->lang ?>/about-the-university/mission-and-vision">
                <?= I18n::translate('discover_asue') ?>
            </a>
        </div>
    </div>
</section>

<section class="section" id="education">
    <div class="wrap">
        <div class="kicker" style="color:var(--red)">
            <?= I18n::translate('education') ?>
        </div>
        <h2 class="display">
            <?= I18n::translate('home_page_education_titile') ?>
        </h2>

        <p class="lead">
            <?= I18n::translate('home_page_education_text') ?>
        </p>
        <div class="grid-4" style="margin-top:46px">
            <?php if (isset($educationLevels) && !empty($educationLevels)): ?>
                <?php foreach ($educationLevels as $i => $educationLevel): ?>
                    <article class="edu-card reveal">
                        <div class="num"><?= NumberHelper::numberZeroFill($i + 1) ?></div>
                        <h3><?= TranslationModel::getTranslation($educationLevel, Yii::$app->globalData->lang) ?></h3>
                        <?= TranslationModel::getTranslation($educationLevel, Yii::$app->globalData->lang, 'text') ?>
                        <?php ?>
                        <a class="link-arrow"
                           href="/<?= Yii::$app->globalData->lang ?>/education/<?= $levelAttachedMenus[$educationLevel->m_id]->url ?>">
                            <?= I18n::translate('view_programs') ?>
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="o1-feature" id="research">
    <div aria-label="Ուսանողական քննարկում"
         style="background: url('/images/home/student-discussion.jpg') center/cover no-repeat" class="o1-feature-image"
         role="img"></div>
    <div class="o1-feature-copy reveal">
        <div class="kicker">
            <?= I18n::translate('home_sience_title') ?>
        </div>
        <h2 class="display">
            <?= I18n::translate('home_sience_title_main') ?>
        </h2>
        <p>
            <?= I18n::translate('home_sience_text') ?>
        </p>
        <div style="margin-top:28px">
            <a class="btn ghost-light" href="/<?= Yii::$app->globalData->lang ?>/news">
                <?= I18n::translate('research_news') ?>
            </a>
        </div>
    </div>
</section>
<section class="section" id="news">
    <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;gap:30px">
            <div>
                <div class="kicker" style="color:var(--red)">
                    <?= I18n::translate('news') ?>
                </div>
                <h2 class="display">
                    <?= I18n::translate('home_news_title') ?>
                </h2>
            </div>
            <a class="link-arrow" href="/<?= Yii::$app->globalData->lang ?>/news">
                <?= I18n::translate('all_news') ?>
            </a>
        </div>
        <div class="grid-3" style="margin-top:38px">

            <?php if (isset($latestNews) && !empty($latestNews)): ?>
                <?php foreach ($latestNews as $latestNewsItem): ?>
                    <article class="news-card reveal">
                        <img alt="Շրջանավարտներ" src="<?= $latestNewsItem->image ?>"/>
                        <small>
                            <?= TranslationModel::getTranslation($latestNewsItem->category, Yii::$app->globalData->lang) ?>
                            ·
                            <?= date('d.m.Y', strtotime($latestNewsItem->date)) ?>
                        </small>
                        <h3><?= TranslationModel::getTranslation($latestNewsItem, Yii::$app->globalData->lang) ?></h3>
                        <p>
                            <?= TranslationModel::getTranslation($latestNewsItem, Yii::$app->globalData->lang, 'short') ?>
                        </p>
                        <a class="link-arrow"
                           href="/<?= Yii::$app->globalData->lang ?>/news/<?= TranslationModel::getTranslation($latestNewsItem, Yii::$app->globalData->lang, 'slug') ?>"><?= I18n::translate('read') ?></a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>


        </div>
    </div>
</section>
<section class="section events-strip" id="events">
    <div class="wrap">
        <div class="kicker" style="color:#d4a1a6">
            <?= I18n::translate('calendar') ?>
        </div>
        <h2 class="display" style="color:#fff">
            <?= I18n::translate('upcoming_events') ?>
        </h2>
        <div style="margin-top:35px">

            <?php if (isset($events) && !empty($events)): ?>
                <?php foreach ($events as $event): ?>
                    <?php
                    $url = '/' . Yii::$app->globalData->lang . '/events/view/' . $event->id;
                    ?>
                    <article class="event-row">
                        <div class="event-date">
                            <b><?= date('d', strtotime($event->date)) ?></b>
                            <span><?= mb_strtoupper(DateHelper::getMonth($event->date, Yii::$app->globalData->lang)) ?></span>
                        </div>
                        <h3>
                            <a href="<?= $url ?>">
                                <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang) ?>
                            </a>
                        </h3>
                        <div class="place">
                            <?= TranslationModel::getTranslation($event, Yii::$app->globalData->lang, 'place') ?> ·
                            <?= substr($event->time, 0, 5) ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>
<section class="section" id="international">
    <div class="wrap">
        <div class="o1-intro-layout">
            <div>
                <div class="kicker" style="color:var(--red)">
                    <?= I18n::translate('international_ASUE') ?>
                </div>
                <h2 class="display">
                    <?= I18n::translate('study_in_Yerevan_Think_Globally') ?>
                </h2>
            </div>
            <div class="o1-intro-copy"><p>
                    <?= I18n::translate('home_international_text') ?>
                </p>
                <div class="grid-3" style="margin-top:28px">
                    <div class="edu-card">
                        <div class="num">01</div>
                        <h3 style="font-size:22px"><?= I18n::translate('home_international_01') ?></h3>
                    </div>
                    <div class="edu-card">
                        <div class="num">02</div>
                        <h3 style="font-size:22px"><?= I18n::translate('home_international_02') ?></h3></div>
                    <div class="edu-card">
                        <div class="num">03</div>
                        <h3 style="font-size:22px">
                            <?= I18n::translate('home_international_03') ?>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section o1-campus" id="campus">
    <div class="wrap">
        <div class="kicker" style="color:var(--red)">Ուսանողական կյանք</div>
        <h2 class="display">Համալսարան՝ նաև լսարանից դուրս</h2>
        <p class="lead">Ակտիվ համայնք, ակումբներ, միջոցառումներ, կարիերայի հնարավորություններ և միջավայր, որտեղ
            ձևավորվում են մասնագիտական ու մարդկային կապեր։</p>
        <div class="campus-grid" style="margin-top:42px">
            <div class="large"><img alt="ՀՊՏՀ շրջանավարտներ" src="/images/home/graduates-wide.jpg"/>
                <div class="caption">Շրջանավարտների օրը ՀՊՏՀ բակում</div>
            </div>
            <div class="small">
                <div><img alt="ՀՊՏՀ գիշերային տեսարան" src="/images/home/campus-night.jpg"/>
                    <div class="caption">Համալսարանական մասնաշենք</div>
                </div>
                <div><img alt="ՀՊՏՀ մուտք" src="/images/home/campus-entrance.jpg"/>
                    <div class="caption">ՀՊՏՀ համալսարանական միջավայր</div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="cta-wide" id="admission">
    <div class="wrap cta-layout">
        <h2><?= I18n::translate('home_admission_text') ?></h2>
        <a class="btn light" href="/<?= Yii::$app->globalData->lang ?>/online-application">
            <?= I18n::translate('admission') ?> <?= date('Y') ?> ↗
        </a>
    </div>
</section>