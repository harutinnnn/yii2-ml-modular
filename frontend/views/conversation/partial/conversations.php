<?php foreach ($conversations as $conversation): ?>

    <a class="converation-item list-item <?= ($conversationId ?? 0) == $conversation->id ? 'active' : '' ?> "
       href="/am/communications?conversationId=<?= $conversation->id ?>" data-id="<?= $conversation->id ?>">

        <?php if ($conversation->type == \common\models\Conversations::TYPE_PRIVATE): ?>
            <i class="fas fa-times-circle remove-conversation-message remove-conversation-item"
               onclick="removePrivateChat(this,<?= $conversation->id ?>)"></i>
        <?php endif; ?>


        <?= $conversation->title ?>
    </a>

<?php endforeach; ?>
