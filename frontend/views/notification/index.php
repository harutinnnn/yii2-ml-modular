<?php

/** @var \common\models\Notifications[] $notifications */

use Codeception\Lib\Notification;
use common\components\I18n;
use common\models\Notifications;

?>


<section class="module-hero">
    <div>
        <div class="eyebrow">Email + in-app</div>
        <h1>Ծանուցումներ</h1>
        <p>Իրադարձությունների, դիմումների, ամրագրումների և համակարգային փոփոխությունների միասնական պատմություն։</p>
    </div>
    <div class="status-box"><strong>5 նոր</strong><span>Բոլորը · Կարևոր · Չկարդացված</span></div>
</section>
<section class="module-section">
    <table class="data-table">
        <thead>
        <tr>
            <th>Տեսակ</th>
            <th>Հաղորդագրություն</th>
            <th>Ալիք</th>
            <th>Ամսաթիվ</th>
            <th>Կարգավիճակ</th>
        </tr>
        </thead>
        <tbody>
        <?php if (isset($notifications) && !empty($notifications)) : ?>
            <?php foreach ($notifications as $notification) : ?>
                <tr>
                    <td><?= I18n::translate($notification->type) ?></td>
                    <td><?= $notification->message ?></td>
                    <td><?= $notification->channel ?></td>
                    <td><?= date('d.m.Y H:i',strtotime($notification->created_at)) ?></td>
                    <td>
                        <?= Notifications::getStatusLabel($notification->status) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</section>
