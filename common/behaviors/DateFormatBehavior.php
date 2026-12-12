<?php

namespace common\behaviors;

use Yii;
use yii\base\Behavior;

class DateFormatBehavior extends Behavior
{
    public $format = 'php:d.m.Y H:i:s';

    public function getCreatedDate()
    {
        return $this->formatDate('created_at');
    }

    public function getUpdatedDate()
    {
        return $this->formatDate('updated_at');
    }

    private function formatDate($attribute)
    {
        $value = $this->owner->$attribute ?? null;

        return $value !== null
            ? Yii::$app->formatter->asDatetime($value, $this->format)
            : null;
    }
}