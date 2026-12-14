<?php

namespace common\components;

class EntityTypes
{
    const APPLICANT = 'APPLICANT';
    const STUDENT = 'STUDENT';
    const TEACHER = 'TEACHER';
    const USER = 'USER';
    const ADMIN = 'ADMIN';
    const JOURNAL = 'JOURNAL';
    const NEWS = 'NEWS';


    public static function getEntityTypes(): array
    {

        return [
            self::APPLICANT => \Yii::t('app', 'Applicants'),
            self::STUDENT => \Yii::t('app', 'Students'),
            self::TEACHER => \Yii::t('app', 'Teachers'),
            self::USER => \Yii::t('app', 'User'),
            self::ADMIN => \Yii::t('app', 'Admins'),
            self::JOURNAL => \Yii::t('app', 'Journal'),
            self::NEWS => \Yii::t('app', 'News'),
        ];
    }
}
