<?php

return [
    'name' => 'ASUE',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    'components' => [
        'globalData' => [
            'class' => 'common\components\GlobalData',
        ],
        'cache' => [
            'class' => \yii\caching\FileCache::class,
        ],
    ],
];
