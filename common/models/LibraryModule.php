<?php

namespace common\models;

use common\components\StatusList;
use Yii;

/**
 * This is the model class for table "library_module".
 *
 * @property int $id
 * @property int $status
 * @property int $pos
 * @property string $slug
 * @property string|null $created_at
 * @property string|null $img
 *
 * @property LibraryModuleMl[] $translations
 */
class LibraryModule extends TranslationModel
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'library_module';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status'], 'default', 'value' => 0],
            [['status', 'pos'], 'integer'],
            [['pos', 'slug'], 'required'],
            [['created_at'], 'safe'],
            [['img'],'string'],
            [['status'], 'in', 'range' => array_keys(self::statusOptions())],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => \Yii::t('app', 'ID'),
            'status' => \Yii::t('app', 'Status'),
            'pos' => \Yii::t('app', 'Pos'),
            'slug' => \Yii::t('app', 'Slug'),
            'created_at' => \Yii::t('app', 'Created At'),
            'img' => \Yii::t('app', 'Image'),
        ];
    }

    public function getTranslations()
    {
        return $this->hasMany(LibraryModuleMl::class, ['library_module_id' => 'id'])->indexBy('lang');
    }


    public static function statusOptions(): array
    {
        return [
            StatusList::STATUS_PENDING => \Yii::t('app', 'Pending'),
            StatusList::STATUS_ACTIVE => \Yii::t('app', 'Published')
        ];
    }

    public static function getModulesKeyVal()
    {

        $defaultLanguage = Language::find()->where(['is_default' => 1])->select('code')->scalar();
        $module = LibraryModule::find()
            ->alias('ec')
            ->joinWith('translations ect')
            ->groupBy('ec.id')
            ->all();

        $moduleTmp = [];
        foreach ($module as $moduleItem) {
            $moduleTmp[$moduleItem->id] = $moduleItem->translations[$defaultLanguage]->title;
        }
        return $moduleTmp;
    }

}
