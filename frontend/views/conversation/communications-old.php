<?php

use common\components\I18n;
use common\components\UserRoles;

?>
    <main class="module-main">
        <section class="module-hero">
            <div>
                <div class="eyebrow"><?= I18n::translate('iInternal_communication') ?></div>
                <h1><?= I18n::translate('correspondence') ?></h1>
                <p>
                    Անհատական և permission-based խմբային հաղորդագրություններ՝ ֆայլերով և կարգավիճակներով։
                </p>
            </div>
            <div class="status-box"><strong>3 չկարդացված</strong><span>1 կարևոր · 2 սովորական</span></div>
        </section>

        <section class="module-section message-layout">


            <aside class="panel">

                <?php
                $userType = Yii::$app->session->get('userType');
                ?>
                <?php if (UserRoles::isTeacher()): ?>
                    <div class="find-users-for-chat">
                        <div class="field">

                            <div class="field-wrapper relative chat-user-search-container">
                                <input type="text" id="user-search-field" class="form-control" autocomplete="off"
                                       placeholder="Search user for chat">
                                <i class="fas fa-times clear-user-search d-none"
                                   onclick="clearSearhField(this)"></i>
                                <div class="users-suggest-list">

                                </div>

                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div id="user-private-and-group-chats" ></div>

<!--                --><?php //= $this->render('partial/conversations',
//                        [
//                                'conversations' => $conversations ?? [],
//                                'conversationId' => $conversationId ?? 0
//                        ]
//                ) ?>
                <p class="meta">Խմբի պահպանում՝ 1 ամիս · հիշեցում ջնջումից 2 ժամ առաջ</p>
            </aside>


            <div class="panel">
                <?php if (isset($currentConversation) && !empty($currentConversation)): ?>
                    <span class="badge">Կարդացված</span>
                    <h2><?= $currentConversation->title ?></h2>

                    <p class="meta">
                        Պատասխանատու՝ <?= $currentConversation->creator_->additional->first_name . ' ' . $currentConversation->creator_->additional->last_name ?>
                        · ստեղծվել է <?= date('d.m.Y', strtotime($currentConversation->created_at)) ?>
                    </p>
                    <div class="notice">
                        <strong>Կարևոր</strong>
                        <br>Խնդրում ենք մինչև օգոստոսի 22-ը ներկայացնել գիտական
                        ակտիվության տվյալները։
                    </div>
                    <form>
                        <div id="user-messages" class="user-messages">
                            <?= $this->render('partial/messages',
                                    ['messages' => $messages ?? []]
                            ) ?>

                        </div>

                        <label class="field">
                            <div style="display:flex;flex-direction: row;gap:10px">
                                <span>Պատասխան</span>
                                <div class="message-text-length">255/<span>0</span></div>
                            </div>
                            <textarea id="chat-message"></textarea>
                        </label>


                        <label class="field" style="margin-top: 5px">
                            <input type="file" id="message-attachments" multiple>
                        </label>
                        <button id="send-message-btn" class="btn" type="button"
                                onclick="sendMessage(this,<?= $currentConversation->id ?? 0 ?>)">
                            Ուղարկել
                        </button>

                        <div class="notice hidden" data-confirmation id="conversation-messages">
                            Հաղորդագրությունն ուղարկվել է։ Կարգավիճակ՝ առաքված։
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </section>
    </main>

<?php

$this->registerJs(<<<JS

    let conversationId = {$conversationId};

JS, \yii\web\View::POS_HEAD);


$this->registerJsFile(
        '@web/js/messages.js?' .
        filesize(Yii::getAlias('@frontend/web/js/messages.js')),
        [
                'depends' => [\yii\web\JqueryAsset::class],
                'position' => \yii\web\View::POS_END,
        ]
);

?>