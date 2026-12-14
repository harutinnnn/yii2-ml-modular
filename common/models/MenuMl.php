<?php

namespace common\models;

use yii\db\ActiveRecord;

class MenuMl extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'menu_ml';
    }

    public function rules(): array
    {
        return [
            [['menu_id', 'lang', 'title'], 'required'],
            [['menu_id'], 'integer'],
            [['meta_desc', 'description', 'meta_keywords'], 'string'],
            [['lang'], 'string', 'max' => 8],
            [['title', 'meta_title'], 'string', 'max' => 255],
            [['menu_id', 'lang'], 'unique', 'targetAttribute' => ['menu_id', 'lang']],
            [['menu_id'], 'exist', 'targetClass' => Menu::class, 'targetAttribute' => ['menu_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'menu_id' => \Yii::t('app', 'Menu'),
            'lang' => \Yii::t('app', 'Language'),
            'title' => \Yii::t('app', 'Title'),
            'meta_title' => \Yii::t('app', 'Meta Title'),
            'meta_desc' => \Yii::t('app', 'Meta Description'),
            'description' => \Yii::t('app', 'Description'),
            'meta_keywords' => \Yii::t('app', 'Meta Keywords'),
        ];
    }

    public function getMenu()
    {
        return $this->hasOne(Menu::class, ['id' => 'menu_id']);
    }
}
