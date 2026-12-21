<?php

namespace common\components;

class StatusList
{

    const STATUS_DELETED = 0;
    const STATUS_PUBLISHED = 1;
    const STATUS_INACTIVE = 9;
    const STATUS_ACTIVE = 10;
    const STATUS_PENDING = 2;
    const STATUS_REJECTED = 20;


    public static function getStatusLabel($status = null): string
    {
        $statuses = [
            self::STATUS_DELETED => \Yii::t('app', 'Deleted'),
            self::STATUS_INACTIVE => \Yii::t('app', 'Inactive'),
            self::STATUS_ACTIVE => \Yii::t('app', 'Active'),
            self::STATUS_PENDING => \Yii::t('app', 'Pending'),
            self::STATUS_REJECTED => \Yii::t('app', 'Rejected'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'Published'),
        ];

        return $statuses[$status] ?? \Yii::t('app', 'Unknown');
    }
    public static function getOpenClosedLabel($status = null): string
    {
        $statuses = [
            self::STATUS_DELETED => \Yii::t('app', 'open'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'closed'),
        ];

        return $statuses[$status] ?? \Yii::t('app', 'Unknown');
    }

    public static function statusOptionsShort(): array
    {
        return [
            self::STATUS_PENDING => \Yii::t('app', 'Pending'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'Published'),
        ];
    }
    public static function statusOpenClosed(): array
    {
        return [
            self::STATUS_DELETED => \Yii::t('app', 'open'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'closed'),
        ];
    }

    public static function statusOptionsRejectShort(): array
    {
        return [
            self::STATUS_PENDING => \Yii::t('app', 'Pending'),
            self::STATUS_PUBLISHED => \Yii::t('app', 'Published'),
            self::STATUS_REJECTED => \Yii::t('app', 'Rejected'),
        ];
    }

}
