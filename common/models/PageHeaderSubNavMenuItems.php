<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "page_header_sub_nav_menu_items".
 *
 * @property int $menu_id
 * @property int $side_menu_id
 *
 * @property Menu $menu
 * @property Menu $sideMenu
 */
class PageHeaderSubNavMenuItems extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'page_header_sub_nav_menu_items';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['menu_id', 'side_menu_id'], 'required'],
            [['menu_id', 'side_menu_id'], 'integer'],
            [['menu_id', 'side_menu_id'], 'unique', 'targetAttribute' => ['menu_id', 'side_menu_id']],
            [['menu_id'], 'exist', 'skipOnError' => true, 'targetClass' => Menu::class, 'targetAttribute' => ['menu_id' => 'id']],
            [['side_menu_id'], 'exist', 'skipOnError' => true, 'targetClass' => Menu::class, 'targetAttribute' => ['side_menu_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'menu_id' => \Yii::t('app', 'Menu ID'),
            'side_menu_id' => \Yii::t('app', 'Side Menu ID'),
        ];
    }

    /**
     * Gets query for [[Menu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMenu()
    {
        return $this->hasOne(Menu::class, ['id' => 'menu_id']);
    }

    /**
     * Gets query for [[SideMenu]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSideMenu()
    {
        return $this->hasOne(Menu::class, ['id' => 'side_menu_id']);
    }

}
