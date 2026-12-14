<?php

namespace backend\modules\menu\models;

use common\models\Content;
use common\models\Language;
use common\models\Menu;
use common\models\MenuMl;
use common\models\PageHeaderSubNavMenuItems;
use common\models\PageSideMenuItemsPerMenu;
use common\models\Section;
use Yii;
use yii\base\Model;
use yii\helpers\ArrayHelper;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

class MenuForm extends Model
{
    public $id;
    public ?Menu $menu = null;
    public int $status = Menu::STATUS_PUBLISHED;
    public int $teacher_menu = 0;
    public int $is_flat_menu = 0;
    public int $student_menu = 0;
    public int $show_in_menu = 1;
    public ?int $position = null;
    public ?int $content_id = null;
    public ?int $section_id = null;
    public ?int $parent_id = null;
    public string $url = '';
    public ?string $image = null;
    public ?string $header_image = null;
    public array $translations = [];
    public $imageFile = null;
    public $headerImageFile = null;

    public int $page_blocks = 0;
    public string|null $tag = '';

    private ?array $_languages = null;

    public $sidebar_menus = [];
    public $header_sub_menus = [];

    public function __construct(?Menu $menu = null, $config = [])
    {
        $this->menu = $menu;
        parent::__construct($config);


        if ($this->menu !== null) {

            $this->id = (int)$this->menu->id;
            $this->status = (int)$this->menu->status;
            $this->teacher_menu = (int)$this->menu->teacher_menu;
            $this->is_flat_menu = (int)$this->menu->is_flat_menu;
            $this->student_menu = (int)$this->menu->student_menu;
            $this->show_in_menu = (int)$this->menu->show_in_menu;
            $this->position = $this->menu->position;
            $this->content_id = $this->menu->content_id;
            $this->section_id = $this->menu->section_id;
            $this->parent_id = $this->menu->parent_id;
            $this->url = (string)$this->menu->url;
            $this->image = $this->menu->image;
            $this->header_image = $this->menu->header_image;
            $this->page_blocks = $this->menu->page_blocks;
            $this->tag = $this->menu->tag;


            if (isset($menu->sideMenu) && !empty($menu->sideMenu)) {
                $this->sidebar_menus = ArrayHelper::getColumn($menu->sideMenu, 'side_menu_id');
            }

            if (isset($menu->headerSubNav) && !empty($menu->headerSubNav)) {
                $this->header_sub_menus = ArrayHelper::getColumn($menu->headerSubNav, 'side_menu_id');
            }


            foreach ($this->menu->translations as $translation) {
                $this->translations[$translation->lang] = [
                    'title' => $translation->title,
                    'meta_title' => $translation->meta_title,
                    'meta_desc' => $translation->meta_desc,
                    'description' => $translation->description,
                    'meta_keywords' => $translation->meta_keywords,
                ];
            }
        }

        foreach ($this->getLanguages() as $language) {
            $this->translations[$language->code] = array_merge([
                'title' => '',
                'meta_title' => '',
                'meta_desc' => '',
                'description' => '',
                'meta_keywords' => '',
            ], $this->translations[$language->code] ?? []);
        }
    }

    public function rules(): array
    {
        return [
            [['status', 'show_in_menu', 'url', 'section_id'], 'required'],
            [['tag'], 'default', 'value' => ''],
            [['status', 'show_in_menu', 'position', 'content_id', 'section_id', 'parent_id','page_blocks', 'student_menu', 'teacher_menu', 'is_flat_menu'], 'integer'],
            [['sidebar_menus'], 'each', 'rule' => ['integer']],
            [['header_sub_menus'], 'each', 'rule' => ['integer']],
            [['status'], 'in', 'range' => array_keys(Menu::statusOptions())],
            [['show_in_menu'], 'in', 'range' => [0, 1]],
            [['url','tag'], 'string', 'max' => 255],
            [['translations'], 'safe'],
            [['translations'], 'validateTranslations'],
            [['imageFile', 'headerImageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => ['png', 'jpg', 'jpeg', 'gif', 'webp']],
        ];
    }

    public function load($data, $formName = null): bool
    {
        $scope = $formName ?? $this->formName();
        if ($scope !== '' && isset($data[$scope]) && is_array($data[$scope])) {
            foreach (['content_id', 'section_id', 'parent_id', 'position','page_blocks'] as $field) {
                if (array_key_exists($field, $data[$scope]) && $data[$scope][$field] === '') {
                    $data[$scope][$field] = null;
                }
            }
        }

        return parent::load($data, $formName);
    }

    public function attributeLabels(): array
    {
        return [
            'status' => \Yii::t('app', 'Status'),
            'show_in_menu' => \Yii::t('app', 'Show In Menu'),
            'position' => \Yii::t('app', 'Position'),
            'content_id' => \Yii::t('app', 'Content'),
            'section_id' => \Yii::t('app', 'Section'),
            'parent_id' => \Yii::t('app', 'Parent'),
            'page_blocks' => \Yii::t('app', 'Page block'),
            'tag' => \Yii::t('app', 'Search tag'),
            'url' => \Yii::t('app', 'URL'),
            'imageFile' => \Yii::t('app', 'Image'),
            'headerImageFile' => \Yii::t('app', 'Header Image'),
            'teacher_menu' => \Yii::t('app', 'Teacher menu'),
            'is_flat_menu' => \Yii::t('app', 'Is flat menu'),
            'student_menu' => \Yii::t('app', 'Student menu'),
            'sidebar_menus' => \Yii::t('app', 'Page sidebar menus'),
            'header_sub_menus' => \Yii::t('app', 'Header sub menus'),
            'id' => \Yii::t('app', 'ID'),
            'image' => \Yii::t('app', 'Image'),
            'header_image' => \Yii::t('app', 'Header Image'),
        ];
    }

    public function validateTranslations(string $attribute): void
    {
        foreach ($this->getLanguages() as $language) {
            $data = $this->translations[$language->code] ?? [];
            if (trim((string)($data['title'] ?? '')) === '') {
                $this->addError("translations[{$language->code}][title]", \Yii::t('app', 'Title is required for {value1}.', ['value1' => $language->name]));
            }
        }
    }

    public function save(): bool
    {
        $this->imageFile = UploadedFile::getInstance($this, 'imageFile');
        $this->headerImageFile = UploadedFile::getInstance($this, 'headerImageFile');

        if (!$this->validate()) {
            return false;
        }

        $menu = $this->menu ?? new Menu();
        $menu->status = $this->status;
        $menu->teacher_menu = $this->teacher_menu;
        $menu->is_flat_menu = $this->is_flat_menu;
        $menu->student_menu = $this->student_menu;
        $menu->show_in_menu = $this->show_in_menu;
        $menu->position = $this->position;
        $menu->content_id = $this->content_id ?: null;
        $menu->section_id = $this->section_id ?: null;
        $menu->parent_id = $this->parent_id ?: null;
        $menu->page_blocks = $this->page_blocks ?? 0;
        $menu->tag = $this->tag ?? 0;
        $menu->url = trim($this->url);

        if ($this->imageFile !== null) {
            $menu->image = $this->saveUpload($this->imageFile);
        }
        if ($this->headerImageFile !== null) {
            $menu->header_image = $this->saveUpload($this->headerImageFile);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$menu->save()) {
                $this->addErrors($menu->getErrors());
                $transaction->rollBack();
                return false;
            }

            //Add page sidebar menus


            if ($menu['id']) {
                PageSideMenuItemsPerMenu::deleteAll(['menu_id' => $menu['id']]);

                if (!empty($this->sidebar_menus)) {

                    foreach ($this->sidebar_menus as $sidebar_menu) {

                        $pageSideMenuItemsPerMenu = new PageSideMenuItemsPerMenu();
                        $pageSideMenuItemsPerMenu->menu_id = $menu['id'];
                        $pageSideMenuItemsPerMenu->side_menu_id = $sidebar_menu;
                        $pageSideMenuItemsPerMenu->save();
                    }
                }
            }


            if ($menu['id']) {
                PageHeaderSubNavMenuItems::deleteAll(['menu_id' => $menu['id']]);

                if (!empty($this->header_sub_menus)) {

                    foreach ($this->header_sub_menus as $header_sub_menu) {

                        $PageHeaderSubNavMenuItem = new PageHeaderSubNavMenuItems();
                        $PageHeaderSubNavMenuItem->menu_id = $menu['id'];
                        $PageHeaderSubNavMenuItem->side_menu_id = $header_sub_menu;
                        $PageHeaderSubNavMenuItem->save();
                    }
                }
            }


            MenuMl::deleteAll(['menu_id' => $menu->id]);

            foreach ($this->getLanguages() as $language) {
                $data = $this->translations[$language->code];
                $translation = new MenuMl();
                $translation->menu_id = $menu->id;
                $translation->lang = $language->code;
                $translation->title = trim((string)$data['title']);
                $translation->meta_title = trim((string)($data['meta_title'] ?? '')) ?: null;
                $translation->meta_desc = trim((string)($data['meta_desc'] ?? '')) ?: null;
                $translation->description = trim((string)($data['description'] ?? '')) ?: null;
                $translation->meta_keywords = trim((string)($data['meta_keywords'] ?? '')) ?: null;

                if (!$translation->save()) {
                    $this->addErrors($translation->getErrors());
                    $transaction->rollBack();
                    return false;
                }
            }

            $this->id = $menu->id;
            $transaction->commit();
            $this->menu = $menu;

            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }
    }

    public function getLanguages(): array
    {
        if ($this->_languages === null) {
            $this->_languages = Language::find()->where(['is_active' => 1])->orderBy(['sort_order' => SORT_ASC, 'name' => SORT_ASC])->all();
        }
        return $this->_languages;
    }

    public static function contentOptions(): array
    {
        $items = Content::find()->with('translations')->orderBy(['id' => SORT_DESC])->all();
        $result = ['' => Yii::t('app', 'None')];
        foreach ($items as $item) {
            $result[$item->id] = '#' . $item->id . ' ' . $item->getDisplayTitle();
        }
        return $result;
    }

    public static function sectionOptions(): array
    {
        $items = Section::find()->orderBy(['position' => SORT_ASC, 'title' => SORT_ASC, 'id' => SORT_ASC])->all();
        $result = [];
        foreach ($items as $item) {
            $result[$item->id] = $item->title;
        }
        return $result;
    }

    public static function parentOptions(?int $excludeId = null): array
    {
        $result = ['' => \Yii::t('app', 'No Parent')];
        $items = Menu::find()->with('translations')->where(['!=', 'id', intval($excludeId)])->orderBy(['position' => SORT_ASC, 'id' => SORT_ASC])->all();
        $result = self::getItemsWithParentTitles($items);
//        foreach ($items as $item) {
//            if ($excludeId !== null && $item->id === $excludeId) {
//                continue;
//            }
//            $result[$item->id] = '#' . $item->id . ' ' . $item->getDisplayTitle();
//        }
        return $result;
    }


    public static function getItemsWithParentTitles(array $items): array
    {
        // First create index by ID
        $indexed = [];

        foreach ($items as $item) {
            $indexed[$item['id']] = $item;
        }

        $result = [];
        $cache = [];

        $getFullTitle = function ($id) use (&$getFullTitle, &$indexed, &$cache) {
            if (isset($cache[$id])) {
                return $cache[$id];
            }

            if (!isset($indexed[$id])) {
                return '';
            }

            $item = $indexed[$id];

            $title = $item->getDisplayTitle();
            $parentId = $item['parent_id'];

            if ($parentId && isset($indexed[$parentId])) {
                $parentTitle = $getFullTitle($parentId);

                if ($parentTitle !== '') {
                    $title = $parentTitle . ' |- ' . $title;
                }
            }

            return $cache[$id] = $title;
        };

        foreach ($items as $item) {
            $result[$item['id']] = $getFullTitle($item['id']);
        }

        return $result;
    }

    protected function saveUpload(UploadedFile $file): string
    {
        $basePath = dirname(__DIR__, 4) . '/frontend/web/uploads/menu';
        FileHelper::createDirectory($basePath);
        $name = Yii::$app->security->generateRandomString(16) . '.' . $file->extension;
        $file->saveAs($basePath . '/' . $name);
        return '/uploads/menu/' . $name;
    }
}
