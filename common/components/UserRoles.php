<?php

namespace common\components;

use common\models\User;
use Yii;

class UserRoles
{
    const SUPER_ADMIN = 'super_admin';
    const ADMIN = 'admin';
    const ADMINISTRATIVE_STAFF = 'administrative_staff';
    const APPLICANT = 'applicant';
    const STUDENT = 'student';
    const TEACHER = 'teacher';


    public static function getLoginUserTypeOptions(): array
    {

        return [
            self::STUDENT => I18n::translate(self::STUDENT),
//            self::TEACHER => I18n::translate(self::TEACHER),
            self::ADMINISTRATIVE_STAFF => I18n::translate(self::ADMINISTRATIVE_STAFF),
        ];

    }

    public static function getRoleTitle($userId): string
    {
        $roleName = '';

        $roles = array_keys(Yii::$app->authManager->getRolesByUser($userId));

        if (in_array(UserRoles::STUDENT, $roles)) {
            $roleName = I18n::translate(UserRoles::STUDENT);
        } else if (in_array(UserRoles::TEACHER, $roles)) {
            $roleName = I18n::translate(UserRoles::TEACHER);
        } else if (in_array(UserRoles::ADMINISTRATIVE_STAFF, $roles)) {
            $roleName = I18n::translate(UserRoles::ADMINISTRATIVE_STAFF);
        }

        return $roleName;
    }

    public static function isAdministrativeStaff(): bool
    {
        return !Yii::$app->user->isGuest
            && Yii::$app->authManager->getAssignment(self::ADMINISTRATIVE_STAFF, Yii::$app->user->id) !== null;
    }

    public static function isTeacher(): bool
    {

        $userId = Yii::$app->user->id;
        $user = User::findOne($userId);

        return $user->is_teacher ?? false;

    }

}
