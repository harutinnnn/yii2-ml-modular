<?php

use common\components\I18n;
use common\components\UrlHelper;

?>
<header class="module-header">
    <a href="index.html">
        <img src="/images/logo_am.svg" alt="ՀՊՏՀ"></a>
    <nav>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals"><?= I18n::translate('header_bread_main') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/about"><?= I18n::translate('about_the_journal') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/for-authors"><?= I18n::translate('for_authors') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/publications"><?= I18n::translate('publications') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/archive"><?= I18n::translate('archive') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/contact"><?= I18n::translate('contact') ?></a>
    </nav>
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

    <span><?= implode(' · ', $langList) ?></span>
</header>