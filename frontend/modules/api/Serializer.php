<?php

namespace frontend\modules\api;

use yii\base\Model;
use yii\db\BaseActiveRecord;

class Serializer
{
    public static function normalize($value, $depth = 0)
    {
        if ($depth > 12) {
            return null;
        }
        if ($value instanceof \common\models\User) {
            // User records occur on public profile and staff pages.
            $attributes = $value->getAttributes(['id', 'contact_email', 'is_teacher']);
            if ($value->additional !== null) {
                $attributes['additional'] = $value->additional;
            }
            $value = $attributes;
        } elseif ($value instanceof \common\models\UserAdditionalData) {
            $value = $value->getAttributes(['id', 'user_id', 'first_name', 'last_name', 'middle_name', 'profession',
                'teacher_academic_degree', 'teacher_position', 'teacher_language_proficiency',
                'teacher_work_experience', 'teacher_certificates', 'teacher_subjects_taught']);
        } elseif ($value instanceof BaseActiveRecord) {
            $attributes = $value->getAttributes();
            if ($value->hasMethod('getTranslations')) {
                $attributes['translations'] = $value->translations;
            }
            $value = $attributes;
        } elseif ($value instanceof Model) {
            return ['attributes' => self::normalize($value->getAttributes(), $depth + 1), 'errors' => (object) $value->getErrors()];
        } elseif ($value instanceof \yii\data\Pagination) {
            return ['page' => $value->getPage() + 1, 'pageSize' => $value->getPageSize(),
                'totalCount' => (int) $value->totalCount, 'pageCount' => $value->getPageCount()];
        } elseif ($value instanceof \stdClass) {
            if (!(array) $value) {
                return $value;
            }
            $value = (array) $value;
        } elseif (is_object($value)) {
            return null;
        }
        if (!is_array($value)) {
            return $value;
        }
        $result = [];
        foreach ($value as $key => $item) {
            if ($key === 'errors') {
                $result[$key] = $item;
                continue;
            }
            if (is_string($key) && preg_match('/password|auth_key|access_token|reset_token|verification_token|passport|secret/i', $key)) {
                continue;
            }
            $result[$key] = self::normalize($item, $depth + 1);
        }
        return $result;
    }
}
