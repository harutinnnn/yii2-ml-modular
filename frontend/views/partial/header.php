<?php

use common\components\I18n;
use common\components\UrlHelper;
use common\components\UserRoles;


$user = Yii::$app->user->identity;
$userAdditional = $user?->additional ?? null;


?>
<header class="site-header">
    <a class="brand" href="/<?= Yii::$app->globalData->lang ?>">
        <img alt="ՀՊՏՀ" src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg">
    </a>

    <div class="header-actions">

        <?php if (Yii::$app->user->isGuest): ?>
            <a class="header-link" href="/<?= Yii::$app->globalData->lang ?>/login">
                <?= I18n::translate('login') ?>
            </a>
        <?php else: ?>

            <?php

            $userDashboard = '';
            $usertype = Yii::$app->session->get('userType');

            if ($usertype == UserRoles::STUDENT) {

                $userDashboard = '/student/student-personal-dashboard';

            } else if ($usertype == UserRoles::ADMINISTRATIVE_STAFF && $user->is_teacher) {

                $userDashboard = '/lecturer/personal-dashboard';

            } else if ($usertype == UserRoles::ADMINISTRATIVE_STAFF && !$user->is_teacher) {

                $userDashboard = '/administrative/personal-dashboard';

            }

            ?>
            <a class="header-link" href="/<?= Yii::$app->globalData->lang ?><?= $userDashboard ?>">
                <?= $userAdditional->first_name ?? '-' ?> <?= $userAdditional->last_name ?? '-' ?>
            </a>
        <?php endif; ?>

        <a class="header-link advanced-search" href="/<?= Yii::$app->globalData->lang ?>/search">
            <?= I18n::translate('advanced_search') ?>
        </a>
        <button class="header-link" data-search-open=""><?= I18n::translate('search') ?></button>
        <div class="lang">

            <?php

            $currentUrl = Yii::$app->request->url;


            $langList = [];
            foreach (Yii::$app->globalData->languages as $langCode => $langTitle) {

                if (isset(Yii::$app->globalData->customLanguageSLugs[$langCode])) {


                    if ($langCode == Yii::$app->globalData->lang) {
                        $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<span class="active">' . strtoupper($langCode) . '</span>';
                    } else {
                        $langList[Yii::$app->globalData->customLanguageSLugs[$langCode]] = '<a href="' . Yii::$app->globalData->customLanguageSLugs[$langCode] . '">' . strtoupper($langCode) . '</a>';
                    }

                } else {

                    $newUrl = UrlHelper::findAndChangeUrlLang($currentUrl, $langCode);

                    $isActive = '';
                    if ($langCode == Yii::$app->globalData->lang) {
                        $langList[$langCode] = '<span class="active">' . strtoupper($langCode) . '</span>';
                    } else {
                        $langList[$langCode] = '<a href="' . $newUrl . '">' . strtoupper($langCode) . '</a>';
                    }
                }
            }
            ?>
            <?= implode(' · ', $langList) ?>
        </div>
        <button aria-label="Բացել մենյուն" class="burger" data-menu-open=""><i></i></button>
    </div>
</header>