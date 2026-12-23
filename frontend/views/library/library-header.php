<?php

use common\components\UrlHelper;

?>
<header class="module-header">
    <a href="/<?= Yii::$app->globalData->lang ?>">
        <img src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg" alt="ՀՊՏՀ">
    </a>
    <nav>
        <a href="#digital">Էլեկտրոնային գրադարան</a>
        <a href="#resources">Առցանց ռեսուրսներ</a>
        <a href="#services">Ծառայություններ</a>
        <a href="#users">Օգտատերերին</a>
        <a href="#about">Գրադարանի մասին</a>
    </nav>
    <span>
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
    </span>
</header>