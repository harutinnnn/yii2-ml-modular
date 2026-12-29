<?php

namespace common\components;

use common\helpers\EditorJsHelper;
use kartik\export\ExportMenu;
use yii\helpers\ArrayHelper;

class ExportTools
{

    public static function export($dataProvider, $fields = ['title', 'text'], $columns = ['id','status'])
    {
        foreach ($columns as $index => $column) {
            if ($column === 'status') {
                $columns[$index] = [
                    'attribute' => 'status',
                    'format' => 'text',
                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                ];
            }
        }

        foreach (['am', 'en', 'ru'] as $language) {

            foreach ($fields as $field) {

                $columns[] = [
                    'label' => strtoupper($language) . ' ' . ucfirst($field),

                    'value' => function ($model) use ($language, $field) {
                        foreach ($model->translations as $translation) {
                            if ($translation->lang === $language) {
                                if ($field == 'text') {
                                    return EditorJsHelper::render($translation->$field);
                                } else {
                                    return $translation->$field;
                                }
                            }
                        }
                        return '';
                    },
                ];
            }
        }
        $columns[] = 'created_at';
        $columns[] = 'updated_at';

        return ExportMenu::widget([
            'dataProvider' => $dataProvider,
            'columns' => $columns,
            'filename' => 'users',
            'clearBuffers' => true,
            'bsVersion' => '4.x',
            'exportConfig' => [
                ExportMenu::FORMAT_HTML => false,
                ExportMenu::FORMAT_CSV => [
                    'label' => 'CSV',
                ],
                ExportMenu::FORMAT_TEXT => false,
//                ExportMenu::FORMAT_PDF => false,
                ExportMenu::FORMAT_EXCEL => [
                    'label' => 'Excel XLS',
                ],

                ExportMenu::FORMAT_EXCEL_X => [
                    'label' => 'Excel XLSX',
                ],
            ],
        ]);

    }
   public static function exportUsers($dataProvider, $fields = ['title', 'text'], $columns = ['id','status'])
    {
        $expandedColumns = [];
        foreach ($columns as $relation => $column) {
            if (is_string($relation) && is_array($column)) {
                foreach ($column as $attribute) {
                    $path = $relation . '.' . $attribute;
                    $expandedColumns[] = [
                        'attribute' => $path,
                        'format' => 'text',
                        'value' => static fn($model) => ArrayHelper::getValue($model, $path, '') ?? '',
                    ];
                }
            } else {
                $expandedColumns[] = $column;
            }
        }
        $columns = $expandedColumns;

        foreach ($columns as $index => $column) {
            if ($column === 'status') {
                $columns[$index] = [
                    'attribute' => 'status',
                    'format' => 'text',
                    'value' => static fn($model) => StatusList::getStatusLabel($model->status),
                ];
            }
        }

        foreach (['am', 'en', 'ru'] as $language) {

            foreach ($fields as $field) {

                $columns[] = [
                    'label' => strtoupper($language) . ' ' . ucfirst($field),

                    'value' => function ($model) use ($language, $field) {
                        foreach ($model->translations as $translation) {
                            if ($translation->lang === $language) {
                                if ($field == 'text') {
                                    return EditorJsHelper::render($translation->$field);
                                } else {
                                    return $translation->$field;
                                }
                            }
                        }
                        return '';
                    },
                ];
            }
        }
        $columns[] = 'created_at';
        $columns[] = 'updated_at';

        return ExportMenu::widget([
            'dataProvider' => $dataProvider,
            'columns' => $columns,
            'filename' => 'users',
            'clearBuffers' => true,
            'bsVersion' => '4.x',
            'exportConfig' => [
                ExportMenu::FORMAT_HTML => false,
                ExportMenu::FORMAT_CSV => [
                    'label' => 'CSV',
                ],
                ExportMenu::FORMAT_TEXT => false,
//                ExportMenu::FORMAT_PDF => false,
                ExportMenu::FORMAT_EXCEL => [
                    'label' => 'Excel XLS',
                ],

                ExportMenu::FORMAT_EXCEL_X => [
                    'label' => 'Excel XLSX',
                ],
            ],
        ]);

    }

    public static function exportEventApplicants($dataProvider)
    {


        $columns = [
            'id',
        ];

        $columns[] = 'created_at';
        $columns[] = 'updated_at';
        $columns[] = 'event_id';
        $columns[] = 'first_name';
        $columns[] = 'last_name';
        $columns[] = 'email';
        $columns[] = 'phone';

        return ExportMenu::widget([
            'dataProvider' => $dataProvider,
            'columns' => $columns,
            'filename' => 'users',
            'clearBuffers' => true,
            'bsVersion' => '4.x',
            'exportConfig' => [
                ExportMenu::FORMAT_HTML => false,
                ExportMenu::FORMAT_CSV => [
                    'label' => 'CSV',
                ],
                ExportMenu::FORMAT_TEXT => false,
//                ExportMenu::FORMAT_PDF => false,
                ExportMenu::FORMAT_EXCEL => [
                    'label' => 'Excel XLS',
                ],

                ExportMenu::FORMAT_EXCEL_X => [
                    'label' => 'Excel XLSX',
                ],
            ],
        ]);

    }


}
