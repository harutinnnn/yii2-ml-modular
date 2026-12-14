<?php

namespace common\models;

class TranslationModel extends \yii\db\ActiveRecord
{


    public static function getDisplayTitle($model, $attr = 'title'): string | null
    {
        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();


        if ($defaultLanguage) {

            return self::getTranslation($model, $defaultLanguage, $attr);
        }

        foreach ($model->translations as $translation) {
            if ($translation->{$attr} !== '') {
                return $translation->{$attr};
            }
        }

        return \Yii::t('app', 'Untitled');
    }


    public static function getTranslation($model, $lang, $attr = 'title'): string|null
    {
        $translations = $model->translations ?? null;
        return $translations[$lang]->{$attr} ?? ($translations[$lang][$attr] ?? null);
    }
}