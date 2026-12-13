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
            self::STATUS_DELETED => 'Deleted',
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_PENDING => 'Pending',
            self::STATUS_REJECTED => 'Rejected',
            self::STATUS_PUBLISHED => 'Published',
        ];

//        if ($status === null) {
//            return $statuses;
//        }

        return $statuses[$status] ?? 'Unknown';
    }

    public static function statusOptionsShort(): array{
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PUBLISHED => 'Published',
        ];
    }

    public static function statusOptionsRejectShort(): array{
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

}