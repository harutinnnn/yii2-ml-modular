<?php

use common\components\I18n;
use common\models\TranslationModel;

?>

<h2><?= I18n::translate('available_classrooms') ?></h2>

<table class="data-table">
    <thead>
    <tr>
        <th><?= I18n::translate('classroom') ?></th>
        <th><?= I18n::translate('building') ?></th>
        <th><?= I18n::translate('capacity') ?></th>
        <th><?= I18n::translate('equipment') ?></th>
        <th><?= I18n::translate('status') ?></th>
    </tr>
    </thead>
    <tbody>
    <?php if (isset($rooms) && !empty($rooms)): ?>
        <?php foreach ($rooms as $room): ?>
            <tr>
                <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang) ?></td>
                <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang, 'building') ?></td>
                <td><?= $room->capacity ?></td>
                <td><?= TranslationModel::getTranslation($room, Yii::$app->globalData->lang, 'equipment') ?></td>
                <td>
                    <div style="display: flex;">
                                <span class="badge <?= $room->is_busy ? '' : 'success' ?>">
                                    <?= $room->is_busy ? I18n::translate('busy') : I18n::translate('available') ?>
                                </span>

                        <div style="margin-left: auto" class="get-room-times"
                             data-room-id="<?= $room->id ?>">
                            <i class="fa fa-chevron-down">
                                See times
                            </i>
                        </div>

                    </div>
                </td>
            </tr>
            <tr class="d-none times-<?= $room->id ?> room-times-container">
                <td colspan="5">
                    <div style="width: 100%" class="room-times">

                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php endif; ?>

    </tbody>
</table>