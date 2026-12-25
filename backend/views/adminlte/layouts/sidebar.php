<?php

use common\components\RbacUtilities;
use common\components\UserRoles;
use yii\helpers\Html;
use yii\helpers\Url;


$email = Yii::$app->user->isGuest ? Yii::t('app', 'Guest') : Yii::$app->user->identity->email;
$menuItems = [

        ['label' => Yii::t('app', 'dashboard'), 'icon' => 'tachometer-alt', 'url' => ['/site/index'],
                'visible' => RbacUtilities::allowRoles(['admin', 'teacher'])
        ],
        [
                'label' => Yii::t('app', 'university'),
                'icon' => 'university',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'structure'), 'icon' => 'th', 'url' => ['/university/university-structure/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'university-structure'
                        ],
                        ['label' => Yii::t('app', 'centers_and_laboratories'), 'icon' => 'flask', 'url' => ['/university/centers-and-laboratories/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'centers-and-laboratories'
                        ],
                        ['label' => Yii::t('app', 'documents'), 'icon' => 'file-alt', 'url' => ['/university/statute/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'statute'
                        ],
                        ['label' => Yii::t('app', 'subdivisions'), 'icon' => 'building', 'url' => ['/university/subdivisions/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'subdivisions'
                        ],

                ]
        ],

        [
                'label' => Yii::t('app', 'documents'),
                'icon' => 'file-alt',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'document_categories'), 'icon' => 'gem', 'url' => ['/documents/document-categories/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'document-categories'
                        ],


                        ['label' => Yii::t('app', 'procurement'), 'icon' => 'file-alt', 'url' => ['/documents/procurement/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'procurement'
                        ],

                        ['label' => Yii::t('app', 'jobs'), 'icon' => 'file-alt', 'url' => ['/documents/jobs/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'jobs'
                        ],

                        ['label' => Yii::t('app', 'Statute'), 'icon' => 'file-alt', 'url' => ['/documents/statute/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'statute'
                        ],

                        ['label' => Yii::t('app', 'Reports'), 'icon' => 'file-alt', 'url' => ['/documents/reports/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'reports'
                        ],

                        ['label' => Yii::t('app', 'Internal regulations'), 'icon' => 'file-alt', 'url' => ['/documents/international-accreditation/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'international_accreditation'
                        ],


                ]
        ],

        [
                'label' => Yii::t('app', 'users'),
                'icon' => 'users',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'applicant'), 'icon' => 'users', 'url' => ['/user/applicant/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'applicant'
                        ],
                        ['label' => Yii::t('app', 'students'), 'icon' => 'users', 'url' => ['/user/student/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'student'
                        ],
                        ['label' => Yii::t('app', 'staff'), 'icon' => 'chalkboard-teacher', 'url' => ['/user/teacher/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'teacher'
                        ],
                        ['label' => Yii::t('app', 'admins'), 'icon' => 'users-cog', 'url' => ['/user/admin/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'admin'
                        ],
                ]
        ],

        [
                'label' => Yii::t('app', 'menus_contents'),
                'icon' => 'list',
                'visible' => RbacUtilities::allowRoles(['admin']),

                'items' => [
                        ['label' => Yii::t('app', 'sections'), 'icon' => 'folder', 'url' => ['/section/section/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'section'
                        ],
                        ['label' => Yii::t('app', 'menu'), 'icon' => 'bars', 'url' => ['/menu/menu/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'menu'
                        ],
                        ['label' => Yii::t('app', 'content_items'), 'icon' => 'copy', 'url' => ['/content/content/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'content'
                        ],
                        ['label' => Yii::t('app', 'page_blocks'), 'icon' => 'th-large', 'url' => ['/content/page-block/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'page-block' || Yii::$app->controller->id == 'page-block-item'
                        ],
                        ['label' => Yii::t('app', 'email_contents'), 'icon' => 'envelope', 'url' => ['/email-content/email-content/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'email-content'
                        ],

                ]
        ],

        [
                'label' => Yii::t('app', 'faculties_chairs'),
                'icon' => 'user-graduate',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'faculties'), 'icon' => 'folder', 'url' => ['/faculties/faculty/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'faculty'
                        ],
                        ['label' => Yii::t('app', 'chairs'), 'icon' => 'chalkboard-teacher', 'url' => ['/faculties/chair/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'chair'
                        ],
                ]
        ],


        [
                'label' => Yii::t('app', 'journals'),
                'icon' => 'journal-whills',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'journals'), 'icon' => 'newspaper', 'url' => ['/journal/journal/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'journal'
                        ],
                        ['label' => Yii::t('app', 'journal_authors'), 'icon' => 'users', 'url' => ['/journal/journal-authors/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'journal-authors'
                        ],
                        ['label' => Yii::t('app', 'journal_sections'), 'icon' => 'th-list', 'url' => ['/journal/journal-sections/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'journal-sections'
                        ],
                        ['label' => Yii::t('app', 'submitted_articles'), 'icon' => 'newspaper', 'url' => ['/journal/submitted-articles/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'submitted-articles'
                        ]
                ]
        ],

        [
                'label' => Yii::t('app', 'education'),
                'icon' => 'graduation-cap',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'education_levels'), 'icon' => 'graduation-cap', 'url' => ['/education/education-levels/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'education-levels'
                        ],
                        ['label' => Yii::t('app', 'educational_programs'), 'icon' => 'graduation-cap', 'url' => ['/education/educational-programs/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'educational-programs'
                        ],
                        ['label' => Yii::t('app', 'schedule'), 'icon' => 'clipboard-list', 'url' => ['/education/schedule/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'schedule'
                        ],
                ]
        ],

        [
                'label' => Yii::t('app', 'science'),
                'icon' => 'book-reader',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'electronic_library'), 'icon' => 'book', 'url' => ['/library/library-module/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'library-module'
                        ],

                        ['label' => Yii::t('app', 'library_items'), 'icon' => 'icons', 'url' => ['/library/library-item/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'library-item'
                        ],
                        ['label' => Yii::t('app', 'online_resources'), 'icon' => 'atlas', 'url' => ['/library/online-resources/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'online-resources'
                        ],
                        ['label' => Yii::t('app', 'online_services'), 'icon' => 'atlas', 'url' => ['/library/online-services/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'online-services'
                        ],
                        ['label' => Yii::t('app', 'conferences_seminars'), 'icon' => 'atlas', 'url' => ['/library/conferences-and-seminars/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'conferences-and-seminars'
                        ],
                        ['label' => Yii::t('app', 'articles_and_books'), 'icon' => 'book', 'url' => ['/library/articles-and-books/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'articles-and-books'
                        ],
                ]
        ],

        ['label' => Yii::t('app', 'conversations_groups'), 'icon' => 'comments', 'url' => ['/conversations/index'],
                'visible' => RbacUtilities::allowRoles([UserRoles::ADMIN, UserRoles::TEACHER]), 'active' => Yii::$app->controller->id == 'conversations'
        ],

        [
                'label' => Yii::t('app', 'news_media'),
                'icon' => 'rss-square',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [
                        ['label' => Yii::t('app', 'news'), 'icon' => 'newspaper', 'url' => ['/news/news/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'news'
                        ],
                        ['label' => Yii::t('app', 'events'), 'icon' => 'calendar-alt', 'url' => ['/news/events/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'events'
                        ],
                        ['label' => Yii::t('app', 'announcements'), 'icon' => 'bullhorn', 'url' => ['/news/announcements/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'announcements'
                        ],
                        ['label' => Yii::t('app', 'categories'), 'icon' => 'gem', 'url' => ['/news/news-categories/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'news-categories'
                        ],

                        ['label' => Yii::t('app', 'news_tags'), 'icon' => 'tags', 'url' => ['/news/news-tags/index'],
                                'visible' => RbacUtilities::allowRoles(['moderator', 'admin']),
                                'active' => Yii::$app->controller->id == 'news-tags'
                        ],
                ]
        ],

        ['label' => Yii::t('app', 'faq'), 'icon' => 'question-circle', 'url' => ['/faq/faq/index'],
                'visible' => RbacUtilities::allowRoles([UserRoles::ADMIN]), 'active' => Yii::$app->controller->id == 'faq'
        ],


        ['label' => Yii::t('app', 'rooms'), 'icon' => 'person-booth', 'url' => ['/rooms/rooms/index'],
                'visible' => RbacUtilities::allowRoles(['admin'])
        ],

        ['label' => Yii::t('app', 'actions_logs'), 'icon' => 'boxes', 'url' => ['/action-logs/index'],
                'visible' => RbacUtilities::allowRoles(['admin'])
        ],


        [
                'label' => Yii::t('app', 'languages_settings'),
                'icon' => 'sliders-h',
                'visible' => RbacUtilities::allowRoles(['admin']),
                'items' => [

                        ['label' => Yii::t('app', 'frontend_languages'), 'icon' => 'tags', 'url' => ['/frontend-language/frontend-language/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'frontend-language'
                        ],

                        ['label' => Yii::t('app', 'languages'), 'icon' => 'language', 'url' => ['/language/language/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'language'
                        ],

                        ['label' => Yii::t('app', 'settings'), 'icon' => 'cogs', 'url' => ['/settings/setting/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'setting'
                        ],
                        ['label' => Yii::t('app', 'statuses'), 'icon' => 'toggle-off', 'url' => ['/statuses/status/index'],
                                'visible' => RbacUtilities::allowRoles(['admin']),
                                'active' => Yii::$app->controller->id == 'status'
                        ],

                ]
        ],


        [
                'label' => \Yii::t('app', 'RBAC'),
                'icon' => 'user-shield',
                'visible' => RbacUtilities::allowRoles([UserRoles::SUPER_ADMIN]),
                'items' => [
                        [
                                'label' => Yii::t('app', 'assignment'),
                                'icon' => 'users',
                                'url' => ['/admin/assignment/index'],
                                'visible' => RbacUtilities::allowRoles([UserRoles::SUPER_ADMIN]),
                                'active' => Yii::$app->controller->id == 'assignment'
                        ],
                        [
                                'label' => Yii::t('app', 'role'),
                                'icon' => 'user-tag',
                                'url' => ['/admin/role/index'],
                                'visible' => RbacUtilities::allowRoles([UserRoles::SUPER_ADMIN]),
                                'active' => Yii::$app->controller->id == 'role'
                        ],
                        [
                                'label' => Yii::t('app', 'route'),
                                'icon' => 'route',
                                'url' => ['/admin/route/index'],
                                'visible' => RbacUtilities::allowRoles([UserRoles::SUPER_ADMIN])
                        ],
                ],
        ],


        ['label' => \Yii::t('app', 'Yii Tools'), 'header' => true, 'visible' => YII_ENV_DEV && RbacUtilities::allowRoles(['admin'])],

        ['label' => \Yii::t('app', 'Gii'), 'icon' => 'file-code', 'url' => ['/gii'], 'target' => '_blank', 'visible' => YII_ENV_DEV && RbacUtilities::allowRoles(['admin'])],

        ['label' => \Yii::t('app', 'Debug'), 'icon' => 'bug', 'url' => ['/debug'], 'target' => '_blank', 'visible' => YII_ENV_DEV && RbacUtilities::allowRoles(['admin'])],
];

?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= Url::to(['/site/index']) ?>" class="brand-link">
        <img src="<?= $assetDir ?>/img/AdminLTELogo.png"
             alt="<?= \yii\helpers\Html::encode(\Yii::t('app', 'AdminLTE Logo')) ?>"
             class="brand-image img-circle elevation-3"
             style="opacity: .8">
        <span class="brand-text font-weight-light"><?= Html::encode(Yii::$app->name) ?></span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= $assetDir ?>/img/user2-160x160.jpg" class="img-circle elevation-2"
                     alt="<?= \yii\helpers\Html::encode(\Yii::t('app', 'User Image')) ?>">
            </div>
            <div class="info">
                <a href="<?= Url::to(['/site/index']) ?>" class="d-block"><?= Html::encode($email) ?></a>
            </div>
        </div>

        <nav class="mt-2">
            <?= \hail812\adminlte\widgets\Menu::widget([
                    'items' => $menuItems,
            ]) ?>
        </nav>
    </div>
</aside>
