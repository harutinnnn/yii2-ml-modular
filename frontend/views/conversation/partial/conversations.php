<?php foreach ($conversations as $conversation): ?>

    <?php if ($conversationId == $conversation->id): ?>
        <?= \yii\helpers\Html::hiddenInput('conversationId', $conversation->id, ['id' => 'conversationId']) ?>
    <?php endif; ?>

    <a class="list-item <?= $conversationId == $conversation->id ? 'active' : '' ?>"
       href="/am/communications?conversationId=<?= $conversation->id ?>">
        <?= $conversation->title ?>
    </a>

<?php endforeach; ?>
