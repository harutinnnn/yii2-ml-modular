<?php

use common\components\I18n;
use common\models\TranslationModel;


$title = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang);
$desc = TranslationModel::getTranslation($journal, Yii::$app->globalData->lang, 'description');

?>

<section class="module-hero">
    <div>
        <div class="eyebrow"><?= $title ?></div>
        <h1><?= I18n::translate('about_the_journal') ?></h1>
        <p>
            <?= strip_tags($desc) ?>
        </p>
    </div>
    <div class="status-box">
        <strong><?= I18n::translate('open_access') ?></strong>
        <span>Peer reviewed · DOI · տարեկան 4 համար</span>
    </div>
</section>
<nav class="module-tabs">
    <a href="#mission">Նպատակ և տեսլական</a>
    <a href="#board">Խմբագրական խորհուրդ</a>
    <a href="#policies">Քաղաքականություններ</a>
    <a href="#indexing">Ինդեքսացիա</a>
</nav>

<section id="mission" class="module-section">
    <h2>Նպատակ և տեսլական</h2>
    <p>Ամսագիրը տարածում է տնտեսագիտության, կառավարման և հանրային քաղաքականության արդիական հետազոտությունները՝
        ապահովելով գիտական բարեվարքություն և բաց հասանելիություն։</p>
</section>

<section id="board" class="module-section">
    <h2>Խմբագրական խորհուրդ և խորագրեր</h2>
    <div class="cards">
        <div class="panel">
            <h3>Գլխավոր խմբագիր</h3>
            <p>Տնտեսագիտության դոկտոր, պրոֆեսոր</p>
        </div>
        <div class="panel">
            <h3>Միջազգային խորհուրդ</h3>
            <p>Հայաստան · Եվրոպա · ԱՄՆ · Ասիա</p>
        </div>
        <div class="panel">
            <h3>Խորագրեր</h3>
            <p>Տնտեսագիտություն, ֆինանսներ, կառավարում, հանրային քաղաքականություն</p>
        </div>
    </div>
</section>

<section id="policies" class="module-section">
    <h2>Հրապարակման քաղաքականություններ</h2>
    <ul class="checklist">
        <li>Հեղինակային իրավունք</li>
        <li>Հրապարակման էթիկա</li>
        <li>Կրկնակի կույր գրախոսություն</li>
        <li>Բաց հասանելիություն</li>
        <li>Հակագրագողության քաղաքականություն</li>
        <li>Արհեստական բանականության օգտագործման քաղաքականություն</li>
    </ul>
</section>
<section id="indexing" class="module-section">
    <h2>Ինդեքսացիա</h2>
    <p>DOI/Crossref պատրաստ կառուցվածք, մատենագիտական մետատվյալներ և որոնելի հոդվածային էջեր։</p>
</section>
