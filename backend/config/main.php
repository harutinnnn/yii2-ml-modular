<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'language' => 'hy',
    'sourceLanguage' => 'en-US',

    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log'],
    'layout' => 'main',
    'controllerMap' => [
        'elfinder' => [
            'class' => \mihaildev\elfinder\Controller::class,
            'access' => ['@'],
            'disabledCommands' => ['netmount'],
            'managerOptions' => [
                'noConflict' => true,
            ],
            'roots' => [
                [
                    'baseUrl' => '/uploads',
                    'basePath' => dirname(__DIR__, 2) . '/frontend/web/uploads',
                    'path' => 'content',
                    'name' => 'Content Images',
                ],
            ],
        ],
    ],
    'modules' => [
        'gridview' => [
            'class' => '\kartik\grid\Module',
        ],
        'admin' => [
            'class' => 'mdm\admin\Module',
            'controllerMap' => [
                'assignment' => [
                    'class' => 'backend\controllers\AssignmentController',
                    'userClassName' => 'common\models\User',
                    'usernameField' => 'email',
                ],
                'role' => [
                    'class' => 'backend\controllers\RoleController',
                ],
                'route' => [
                    'class' => 'backend\controllers\RouteController',
                ],
                'permission' => [
                    'class' => 'backend\controllers\PermissionController',
                ],
            ],
        ],

        'university' => [
            'class' => \backend\modules\university\Module::class,
        ],
        'user' => [
            'class' => \backend\modules\user\Module::class,
        ],
        'faculties' => [
            'class' => \backend\modules\faculties\Module::class,
        ],
        'menu' => [
            'class' => \backend\modules\menu\Module::class,
        ],
        'content' => [
            'class' => \backend\modules\content\Module::class,
        ],
        'page-block' => [
            'class' => \backend\modules\content\Module::class,
        ],
        'posts' => [
            'class' => \backend\modules\posts\Module::class,
        ],
        'faq' => [
            'class' => \backend\modules\faq\Module::class,
        ],
        'news' => [
            'class' => \backend\modules\news\Module::class,
        ],
        'education' => [
            'class' => \backend\modules\education\Module::class,
        ],
        'library' => [
            'class' => \backend\modules\library\Module::class,
        ],
        'journal' => [
            'class' => \backend\modules\journal\Module::class,
        ],
        'email-content' => [
            'class' => \backend\modules\emailcontent\Module::class,
        ],
        'frontend-language' => [
            'class' => \backend\modules\frontendlanguage\Module::class,
        ],
        'language' => [
            'class' => \backend\modules\language\Module::class,
        ],
        'section' => [
            'class' => \backend\modules\section\Module::class,
        ],
        'settings' => [
            'class' => \backend\modules\settings\Module::class,
        ],
        'statuses' => [
            'class' => \backend\modules\statuses\Module::class,
        ],
        'documents' => [
            'class' => \backend\modules\documents\Module::class,
        ],
        'rooms' => [
            'class' => \backend\modules\rooms\Module::class,
        ],
    ],
    'as access' => [
        'class' => \mdm\admin\components\AccessControl::class,
        'allowActions' => [
            'site/login',
            'site/logout',
            'site/error',
        ],
    ],
    'components' => [
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => \yii\i18n\PhpMessageSource::class,
                    'basePath' => '@backend/messages',
                ],
            ],
        ],
        'frontendUrlManager' => [
            'class' => 'yii\web\UrlManager',
            'baseUrl' => '',
//            'hostInfo' => 'https://your-frontend-domain.com',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
        ],
        'authManager' => [
            'class' => yii\rbac\DbManager::class,
        ],
        'request' => [
            'csrfParam' => '_csrf-backend',
            'baseUrl' => '/admin',
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the backend
            'name' => 'advanced-backend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'assetManager' => [
            'basePath' => dirname(__DIR__) . '/web/assets',
            'baseUrl' => '/admin/assets',
        ],
        'view' => [
            'theme' => [
                'pathMap' => [
                    '@app/views' => [
                        '@app/views/adminlte',
//                        '@vendor/hail812/yii2-adminlte3/src/views',
                        '@app/views',
                    ],
                ],
            ],
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
        'urlManagerFrontend' => [
            'class' => \yii\web\UrlManager::class,
            'hostInfo' => 'http://asue.local',
            'baseUrl' => '',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
    ],
    'container' => [
        'definitions' => [
            yii\widgets\ActiveField::class => [
                'errorOptions' => [
                    'class' => 'invalid-feedback d-block',
                ],
                // Optional:
                // 'template' => "{label}\n{input}\n{error}\n{hint}",
            ],
        ],
    ],
    'params' => $params,
];
