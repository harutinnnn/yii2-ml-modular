<?php

use common\components\I18n;
use common\components\UrlHelper;
use common\models\TranslationModel;
use yii\helpers\Inflector;

$content = $this->context->pageData;
$journal = $content['journal-p'] ?? null;
$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
$journalSlug = Inflector::slug($title) . '-' . $journal->id;
?>
<header class="module-header">
    <a href="/<?=Yii::$app->globalData->lang ?>">
        <img src="/images/logo_<?= Yii::$app->globalData->lang ?>.svg" alt="ՀՊՏՀ"></a>
    <nav>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals"><?= I18n::translate('header_bread_main') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/about/<?= $journalSlug ?>"><?= I18n::translate('about_the_journal') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/for-authors/<?= $journalSlug ?>"><?= I18n::translate('for_authors') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/publications/<?= $journalSlug ?>"><?= I18n::translate('publications') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/archive/<?= $journalSlug ?>"><?= I18n::translate('archive') ?></a>
        <a href="/<?= Yii::$app->globalData->lang ?>/journals/contact/<?= $journalSlug ?>"><?= I18n::translate('contact') ?></a>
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