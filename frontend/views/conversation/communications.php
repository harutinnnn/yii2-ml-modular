<?php
use common\components\UserRoles;
use frontend\assets\AppAsset;
use yii\helpers\Html;
use yii\helpers\Json;

$baseUrl = '/' . Yii::$app->globalData->lang;
$isStaff = Yii::$app->session->get('userType') === UserRoles::ADMINISTRATIVE_STAFF;
$dashboardUrl = $baseUrl . ($isStaff ? '/lecturer/personal-dashboard' : '/student/student-personal-dashboard');
$notificationsUrl = $baseUrl . '/notifications/' . ($isStaff ? 'teacher' : 'student');
$identity = Yii::$app->user->identity;
$additional = $identity->additional;
$config = [
    'api' => $baseUrl . '/messenger/',
    'sendUrl' => $baseUrl . '/send-message',
    'removeUrl' => $baseUrl . '/remove-message',
    'conversationId' => (int)($conversationId ?? 0),
    'canCreate' => UserRoles::isAdministrativeStaff(),
    'self' => ['id' => (int)$identity->id, 'name' => trim(($additional->first_name ?? '') . ' ' . ($additional->last_name ?? '')), 'image' => $identity->image ?: null],
];
$this->registerCssFile('@web/css/messenger.css', ['depends' => [AppAsset::class]]);
$this->registerJsFile('@web/js/messenger.js', ['depends' => [AppAsset::class]]);
?>
<section class="asue-messenger" data-config="<?= Html::encode(Json::encode($config)) ?>" aria-label="Նամակագրություն">
<svg aria-hidden="true" class="messenger-icon-sprite" xmlns="http://www.w3.org/2000/svg">
    <symbol id="ms-i-chat" viewBox="0 0 24 24"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5H4l-2 2V11.5A8.5 8.5 0 0 1 10.5 3H13a8 8 0 0 1 8 8.5Z"/><path d="M7 9h9M7 13h6"/></symbol>
    <symbol id="ms-i-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v11H3ZM9 21v-8h6v8"/></symbol>
    <symbol id="ms-i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 10h18c0-3-3-3-3-10ZM10 21h4"/></symbol>
    <symbol id="ms-i-book" viewBox="0 0 24 24"><path d="M12 5v16M3 3c4 0 7 0 9 2 2-2 5-2 9-2v16c-4 0-7 0-9 2-2-2-5-2-9-2Z"/></symbol>
    <symbol id="ms-i-search" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m16 16 5 5"/></symbol>
    <symbol id="ms-i-compose" viewBox="0 0 24 24"><path d="M12 4H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h13a2 2 0 0 0 2-2v-7M16 3l5 5M10 14l1-5 8-8 5 5-8 8Z" transform="translate(0 1) scale(.9)"/></symbol>
    <symbol id="ms-i-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/></symbol>
    <symbol id="ms-i-back" viewBox="0 0 24 24"><path d="m14 5-7 7 7 7M7 12h14"/></symbol>
    <symbol id="ms-i-close" viewBox="0 0 24 24"><path d="m6 6 12 12M6 18 18 6"/></symbol>
    <symbol id="ms-i-attach" viewBox="0 0 24 24"><path d="m8 12 7-7a4 4 0 0 1 6 6L11 21a6 6 0 0 1-8-8L13 3M6 15l9-9"/></symbol>
    <symbol id="ms-i-smile" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M8 9h.01M16 9h.01M8 14q4 5 8 0"/></symbol>
    <symbol id="ms-i-send" viewBox="0 0 24 24"><path d="m3 3 19 9-19 9 4-9ZM7 12h15"/></symbol>
    <symbol id="ms-i-check" viewBox="0 0 24 24"><path d="m2 12 5 5L18 6M12 16l3 1 8-9"/></symbol>
    <symbol id="ms-i-file" viewBox="0 0 24 24"><path d="M14 2H5v20h14V7ZM14 2v6h5M8 12h8M8 16h6"/></symbol>
    <symbol id="ms-i-pin" viewBox="0 0 24 24"><path d="M8 3h8l-1 7 4 4H5l4-4ZM12 14v8"/></symbol>
    <symbol id="ms-i-exit" viewBox="0 0 24 24"><path d="M9 4H3v16h6M10 12h12m-5-5 5 5-5 5"/></symbol>
</svg>
<div class="workspace" id="workspace">
    <nav class="rail" aria-label="Արագ հղումներ"><span class="rail-logo" aria-hidden="true">a.</span><a href="<?= Html::encode($dashboardUrl) ?>" aria-label="Իմ միջավայր" title="Իմ միջավայր"><svg><use href="#ms-i-home"/></svg></a><a class="selected" href="<?= Html::encode($baseUrl) ?>/communications" aria-label="Նամակագրություն" aria-current="page" title="Նամակագրություն"><svg><use href="#ms-i-chat"/></svg></a><a href="<?= Html::encode($notificationsUrl) ?>" aria-label="Ծանուցումներ" title="Ծանուցումներ"><svg><use href="#ms-i-bell"/></svg></a><a href="<?= Html::encode($baseUrl) ?>" aria-label="Կրթություն" title="Կրթություն"><svg><use href="#ms-i-book"/></svg></a><a class="rail-bottom" href="<?= Html::encode($dashboardUrl) ?>" aria-label="Վերադառնալ իմ միջավայր" title="Իմ միջավայր"><svg><use href="#ms-i-exit"/></svg></a></nav>
    <aside class="sidebar" aria-label="Զրույցներ">
        <div class="sidebar-heading"><div><p class="eyebrow">Միշտ կապի մեջ</p><h1>Նամակագրություն</h1></div><button class="icon-button accent" id="new-chat" aria-label="Նոր զրույց" title="Նոր զրույց"><svg><use href="#ms-i-compose"/></svg></button></div>
        <label class="search"><svg aria-hidden="true"><use href="#ms-i-search"/></svg><input id="search" type="search" placeholder="Որոնել զրույցներում…" aria-label="Որոնել զրույցներում"></label>
        <div class="filters" role="group" aria-label="Զրույցի տեսակ"><button class="filter active" data-chat-filter="all" aria-pressed="true">Բոլորը <span id="all-count"></span></button><button class="filter" data-chat-filter="group" aria-pressed="false">Խմբեր</button><button class="filter" data-chat-filter="private" aria-pressed="false">Անձնական</button></div>
        <div class="chat-list" id="chat-list"></div>
        <div class="sidebar-footer"><i aria-hidden="true"></i><span id="connection-status">Միացում…</span></div>
    </aside>
    <section class="conversation" aria-label="Ընտրված զրույց">
        <header class="conversation-header"><button class="icon-button back-button" id="back" aria-label="Բոլոր զրույցները"><svg><use href="#ms-i-back"/></svg></button><div id="header-avatar"></div><div class="heading"><h2 id="chat-title"></h2><p id="chat-status"></p></div><span class="header-separator"></span><button class="icon-button" id="toggle-info" aria-label="Զրույցի տվյալներ" aria-controls="details" aria-expanded="true" title="Զրույցի տվյալներ"><svg><use href="#ms-i-info"/></svg></button></header>
        <div class="pinned" id="pinned" hidden><svg aria-hidden="true"><use href="#ms-i-pin"/></svg><div><strong>Ամրացված հաղորդագրություն</strong><p id="pinned-text"></p></div></div>
        <div class="messages" id="messages" role="log" aria-live="polite" aria-relevant="additions" aria-label="Հաղորդագրություններ"></div>
        <p class="messenger-error" id="chat-error" role="alert" hidden></p><div class="composer-wrap"><div class="attachments" id="attachments" hidden></div><form class="composer" id="composer"><input type="file" id="file-input" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" multiple hidden><button class="icon-button" type="button" id="attach" aria-label="Կցել ֆայլ" title="Կցել ֆայլ"><svg><use href="#ms-i-attach"/></svg></button><button class="icon-button" type="button" id="emoji" aria-label="Էմոջիներ" aria-expanded="false" aria-controls="emoji-picker"><svg><use href="#ms-i-smile"/></svg></button><div id="emoji-picker" class="emoji-picker" hidden></div><label class="sr-only" for="message-input">Ձեր հաղորդագրությունը</label><textarea id="message-input" rows="1" placeholder="Գրեք հաղորդագրություն…"></textarea><button class="icon-button send" type="submit" aria-label="Ուղարկել" title="Ուղարկել"><svg><use href="#ms-i-send"/></svg></button></form><div class="composer-note"><span>Enter՝ ուղարկել · Shift + Enter՝ նոր տող</span><span><b id="message-count">0</b>/255 · մինչև 10 ֆայլ</span></div></div>
    </section>
    <button class="details-scrim" id="details-scrim" aria-label="Փակել զրույցի տվյալները" tabindex="-1"></button>
    <aside class="details" id="details" aria-label="Զրույցի տվյալներ"><div class="details-top"><strong>Զրույցի տվյալներ</strong><button class="icon-button" id="close-info" aria-label="Փակել տվյալները"><svg><use href="#ms-i-close"/></svg></button></div><div id="details-content"></div></aside>
</div>
<dialog id="new-dialog" aria-labelledby="dialog-title"><form id="new-form"><div class="dialog-heading"><h2 id="dialog-title">Նոր զրույց</h2><button type="button" class="icon-button" id="close-dialog" aria-label="Փակել"><svg><use href="#ms-i-close"/></svg></button></div><div class="dialog-tabs" role="group" aria-label="Նոր զրույցի տեսակ"><button type="button" data-kind="private" class="active" aria-pressed="true">Անձնական</button><button type="button" data-kind="group" aria-pressed="false">Նոր խումբ</button></div><label class="dialog-label" id="group-name-label" hidden>Խմբի անվանումը<input id="group-name" maxlength="70" placeholder="Օրինակ՝ Կուրսային աշխատանք"></label><label class="dialog-label" id="contact-label" for="contact-search">Գտեք զրուցակցին</label><div class="contact-search"><div class="search"><svg aria-hidden="true"><use href="#ms-i-search"/></svg><input id="contact-search" role="combobox" aria-autocomplete="list" aria-expanded="false" aria-controls="contact-results" aria-describedby="contact-status" autocomplete="off" placeholder="Որոնել անունով կամ ազգանունով…"></div><div class="selected-contacts" id="selected-contacts"></div><p class="contact-hint" id="contact-status" role="status">Մուտքագրեք առնվազն 2 տառ։</p><div class="contact-results" id="contact-results" role="listbox" aria-label="Որոնման արդյունքներ" hidden></div></div><p class="dialog-error" id="dialog-error" role="alert"></p><button type="submit" class="primary-button" id="start-chat">Սկսել զրույցը →</button></form></dialog>

</section>
