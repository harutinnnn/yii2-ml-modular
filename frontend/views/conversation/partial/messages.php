<?php

use common\components\FileHelper;

$userId = Yii::$app->user->id;

?>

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
        <?php if (!empty($messages)): ?>
            <?php foreach ($messages as $message): ?>
                <?php
                $currentUser = $message->sender_id == Yii::$app->getUser()->getId();
//                $isMessageRead = true;
                $isMessageRead = $messagesReads[$message->id] ?? false;
                ?>
                <div class="user-message-item <?= !$isMessageRead ? 'not-read' :'' ?> <?= $currentUser ? 'current-user' : '' ?>" data-message-id="<?= $message->id ?>">
                    <?php if ($currentUser): ?>
                        <i class="fas fa-times-circle remove-conversation-message"
                           onclick="removeMessage(this,<?= $message->id ?>)"></i>
                    <?php endif; ?>

                    <div class="message-user-img">
                        <img src="/images/icons/user-avatar.png" alt="">
                    </div>

                    <div class="message-info flex flex-column">
                        <div class="user-message-item-header">
                            <strong class="user-message-item-name">
                                <?= $message->user->additional->first_name . ' ' . $message->user->additional->last_name ?>
                            </strong>
                            <div class="user-message-date">
                                <?= $message->created_at ?>
                            </div>
                        </div>

                        <div>
                            <div>
                                <?= $message->message ?>
                            </div>

                            <div class="message-files">
                                <?php if ($message->files): ?>
                                    <?php foreach ($message->files as $fileItem): ?>
                                        <div class="message-file-item">

                                            <a
                                                    href="<?= $fileItem->file ?>"
                                                    target="_blank"
                                                    data-toggle="tooltip"
                                                    data-placement="top"
                                                    title="<?= $fileItem->name ?>"

                                            >
                                                <img src="<?= FileHelper::getFileTypeIcon($fileItem->type, $fileItem->file) ?>"
                                                     alt="">
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>


                </div>
            <?php endforeach; ?>
        <?php endif; ?>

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
