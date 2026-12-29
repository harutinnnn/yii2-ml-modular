<?php

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',


    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'modules' => [
        'api' => ['class' => frontend\modules\api\Module::class],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'baseUrl' => '',
        ],
        'authManager' => [
            'class' => yii\rbac\DbManager::class,
        ],
        'user' => [
            'identityClass' => 'common\models\User',
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            // this is the name of the session cookie used for login on the frontend
            'name' => 'advanced-frontend',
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
            'baseUrl' => '/assets',
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                ['class' => frontend\modules\api\UrlRule::class],

                'verify-email' => 'site/verify-email',

                '<language:(en|ru|am)>/contact' => 'contact/index',

                '<language:(en|ru|am)>/notifications/<userType>' => 'notification/index',

                '<language:(en|ru|am)>/faq' => 'faq/index',
                //login
                '<language:(en|ru|am)>/login' => 'site/login',
                '<language:(en|ru|am)>/forgot-password' => 'site/request-password-reset',

                '<language:(en|ru|am)>/lecturer/personal-dashboard' => 'lecturers/personal-dashboard',
                '<language:(en|ru|am)>/lecturer/communications' => 'lecturers/communications',
//                '<language:(en|ru|am)>/lecturer/notifications' => 'lecturers/notifications',

                '<language:(en|ru|am)>/student-life' => 'university-student/student-life',

                '<language:(en|ru|am)>/student/student-personal-dashboard' => 'student/student-personal-dashboard',
                '<language:(en|ru|am)>/student/communications' => 'student/communications',
//                '<language:(en|ru|am)>/student/notifications' => 'student/notifications',

                '<language:(en|ru|am)>/get-conversations/<conversationId>' => 'conversation/get-conversations',
                '<language:(en|ru|am)>/remove-conversation/<conversationId>' => 'conversation/remove-conversation',
                '<language:(en|ru|am)>/get-user-conversations' => 'conversation/get-user-conversations',
                '<language:(en|ru|am)>/communications' => 'conversation/communications',
                '<language:(en|ru|am)>/messenger/<action:(list|history|search|private|create-group|add-members|remove-private)>' => 'messenger/<action>',
                '<language:(en|ru|am)>/send-message' => 'conversation/send-message',
                '<language:(en|ru|am)>/remove-message' => 'conversation/remove-message',
                '<language:(en|ru|am)>/find-user' => 'conversation/find-user',
                '<language:(en|ru|am)>/find-and-create-private-chat' => 'conversation/find-and-create-private-chat',

                '<language:(en|ru|am)>/digital-library/<moduleSlug>' => 'library/module',
                '<language:(en|ru|am)>/digital-library' => 'library/index',
                '<language:(en|ru|am)>/conferences-and-seminars' => 'library/conferences-and-seminars',
                '<language:(en|ru|am)>/conferences-and-seminars-view/<id>' => 'library/conferences-and-seminars-view',
                '<language:(en|ru|am)>/about-the-university/<type:(head-of-department|teacher|administrative)>/profile/<id:\d+>' => 'profile/index',

                '<language:(en|ru|am)>/about-the-university/administrative-management' => 'university/administrative-management',
                '<language:(en|ru|am)>/about-the-university/university-structure' => 'university/university-structure',
                '<language:(en|ru|am)>/about-the-university/centers-and-laboratories' => 'university/centers-and-laboratories',
                '<language:(en|ru|am)>/about-the-university/administrative-units' => 'university/administrative-units',
                '<language:(en|ru|am)>/about-the-university/branches' => 'university/branches',
                '<language:(en|ru|am)>/about-the-university/faculties/<id>' => 'university/faculty-view',
                '<language:(en|ru|am)>/about-the-university/chair/<id>' => 'university/chair',
                '<language:(en|ru|am)>/about-the-university/faculties' => 'university/faculties',
                '<language:(en|ru|am)>/about-the-university/chairs' => 'university/chairs',
                '<language:(en|ru|am)>/about-the-university/<documentType:(strategic-plans|quality-system|international-accreditation|budget-and-reports)>' => 'university/documents',

                '<language:(en|ru|am)>/about-the-university/contact-procurement/<year>' => 'documents/contact-procurement',
                '<language:(en|ru|am)>/about-the-university/contact-procurement' => 'documents/contact-procurement',

                '<language:(en|ru|am)>/about-the-university/jobs/<year>' => 'documents/jobs',
                '<language:(en|ru|am)>/about-the-university/jobs' => 'documents/jobs',

                '<language:(en|ru|am)>/about-the-university/reports/<category>' => 'documents/reports',
                '<language:(en|ru|am)>/about-the-university/reports' => 'documents/reports',

                '<language:(en|ru|am)>/about-the-university/statute' => 'documents/statute',
                '<language:(en|ru|am)>/about-the-university/internal-settings' => 'documents/internal-settings',

                '<language:(en|ru|am)>/education/<type:bachelors-programs|masters-programs|phd-programs>' => 'education/educational-program',

                '<language:(en|ru|am)>/education/<type:bachelors-degree|masters-degree|phd-programs>' => 'education/schedules',
                '<language:(en|ru|am)>/class-schedules' => 'education/schedules',
                '<language:(en|ru|am)>/education/exam-schedules' => 'education/exam-schedules',

                '<language:(en|ru|am)>/education-all' => 'education/all-programs',
                '<language:(en|ru|am)>/<controller>/all-educational-programs' => 'education/all-programs',
                '<language:(en|ru|am)>/education/program/<id:\d+>' => 'education/program',
                '<language:(en|ru|am)>/education/video-lectures' => 'education/video-lectures',

                '<language:(en|ru|am)>/logout' => 'site/logout',

                'email-test/<email>' => 'site/email-test',
                '<language:(en|ru|am)>' => 'site/index',

                '<language:(en|ru|am)>/news/<slug>' => 'news/view',
                '<language:(en|ru|am)>/news' => 'news',

                '<language:(en|ru|am)>/announcements/<slug>' => 'announcements/view',
                '<language:(en|ru|am)>/announcements' => 'announcements',

                '<language:(en|ru|am)>/events/registration/<eventId>' => 'event/registration',
                '<language:(en|ru|am)>/events/get-calendar/<year>/<month>' => 'event/get-calendar',
                '<language:(en|ru|am)>/events/view/<id>' => 'event/view',
                '<language:(en|ru|am)>/events' => 'event',

                '<language:(en|ru|am)>/search' => 'search',

                '<language:(en|ru|am)>/student-registration' => 'admission/student-registration',
                '<language:(en|ru|am)>/online-application' => 'admission/online-application',
                '<language:(en|ru|am)>/admission/online-application' => 'admission/online-application',
                '<language:(en|ru|am)>/admissions' => 'admission/index',

                '<language:(en|ru|am)>/hall-classroom-booking' => 'room-booking/index',
                '<language:(en|ru|am)>/room-book-times/<roomId>' => 'room-booking/room-book-times',
                '<language:(en|ru|am)>/get-available-rooms' => 'room-booking/get-available-rooms',

                '<language:(en|ru|am)>/journals/article/online-view/<number>/<articleId>/<slug>' => 'journals/online-view',
                '<language:(en|ru|am)>/journals/article/<number>/<articleId>/<slug>' => 'journals/article',
                '<language:(en|ru|am)>/journals/article/archived/<number>/<articleId>/<slug>' => 'journals/archived-article',
                '<language:(en|ru|am)>/journals/number/<number>/<slug>' => 'journals/number',
                '<language:(en|ru|am)>/journals/archived-articles/<number>/<slug>' => 'journals/archived-articles',
                '<language:(en|ru|am)>/journals/detail/<slug>' => 'journals/detail',
                '<language:(en|ru|am)>/journals/about/<slug>' => 'journals/about',
                '<language:(en|ru|am)>/journals/for-authors/<slug>' => 'journals/for-authors',
                '<language:(en|ru|am)>/journals/publications/<slug>' => 'journals/publications',
                '<language:(en|ru|am)>/journals/archive/<slug>' => 'journals/archive',
                '<language:(en|ru|am)>/journals/contact/<slug>' => 'journals/contact',
                '<language:(en|ru|am)>/journals' => 'journals/index',

                '<language:(en|ru|am)>/<type:(bachelors-admissions|phd-admissions|masters-admissions|admission-foreign-applicants)>' => 'admission/admission-info',
//                '<language:(en|ru|am)>/bachelors-admissions' => 'admission/admission-info',
//                '<language:(en|ru|am)>/phd-admissions' => 'admission/admission-info',

                '<language:en|ru|am>/<slug1:[^/]+>/<slug2:[^/]+>' => 'content/index',
                '<language:en|ru|am>/<slug1:[^/]+>' => 'content/index',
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
