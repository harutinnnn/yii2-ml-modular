<?php

?>
<?php use common\components\FileHelper;

if (!empty($messages)): ?>
    <?php foreach ($messages as $message): ?>
        <?php
        $currentUser = $message->sender_id == Yii::$app->getUser()->getId();
        ?>
        <div class="user-message-item <?= $currentUser ? 'current-user' : '' ?>">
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