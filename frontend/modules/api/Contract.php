<?php

namespace frontend\modules\api;

/** Explicit action and input contract; no arbitrary inherited actions are exposed. */
class Contract
{
    public const SUPPORTING_ROUTES = [
        '<language:(en|ru|am)>/education/education-programs' => 'education/education-programs',
        '<language:(en|ru|am)>/admission/education-programs' => 'admission/education-programs',
        '<language:(en|ru|am)>/get-chairs' => 'site/get-chairs',
    ];

    public const ACTIONS = [
        'site' => ['index', 'login', 'logout', 'request-password-reset', 'verify-email', 'get-chairs'],
        'contact' => ['index'],
        'lecturers' => ['personal-dashboard', 'communications', 'notifications'],
        'student' => ['student-personal-dashboard', 'communications', 'notifications'],
        'university-student' => ['student-life'],
        'conversation' => ['send-message'],
        'library' => ['index', 'module', 'conferences-and-seminars', 'conferences-and-seminars-view'],
        'profile' => ['index'],
        'university' => ['administrative-management', 'university-structure', 'centers-and-laboratories', 'administrative-units', 'branches', 'faculty-view', 'chair', 'faculties', 'chairs', 'documents'],
        'education' => ['educational-program', 'education-programs', 'schedules', 'exam-schedules', 'all-programs', 'program', 'video-lectures'],
        'news' => ['index', 'view'],
        'announcements' => ['index', 'view'],
        'event' => ['index', 'registration', 'get-calendar', 'view'],
        'search' => ['index'],
        'admission' => ['index', 'online-application', 'admission-info', 'education-programs'],
        'room-booking' => ['index', 'room-book-times', 'get-available-rooms'],
        'journals' => ['online-view', 'article', 'archived-article', 'number', 'archived-articles', 'detail', 'about', 'for-authors', 'publications', 'archive', 'contact', 'index'],
        'content' => ['index'],
    ];

    public static function allows($route)
    {
        [$controller, $action] = array_pad(explode('/', $route, 2), 2, 'index');
        return in_array($action, self::ACTIONS[$controller] ?? [], true);
    }

    public static function forms($route)
    {
        $forms = [
            'site/login' => [\common\models\LoginForm::class],
            'site/request-password-reset' => [\frontend\models\PasswordResetRequestForm::class],
            'contact/index' => [\frontend\models\ContactForm::class],
            'admission/online-application' => [\frontend\models\AdmissionForm::class],
            'event/registration' => [\frontend\models\EventUserRegistration::class],
            'search/index' => [\frontend\models\AdvancedSearchForm::class],
            'conversation/send-message' => [\frontend\models\ConversationForm::class],
            'room-booking/index' => [\frontend\models\BookingForm::class],
            'journals/contact' => [\frontend\models\JournalContactForm::class],
            'student/student-personal-dashboard' => [\frontend\models\StudentDataForm::class, \frontend\models\ScientificPortfolioForm::class],
            'lecturers/personal-dashboard' => [\frontend\models\TeacherDataForm::class, \common\models\ArticlesAndBooksRequests::class],
        ];
        return $forms[$route] ?? [];
    }

    public static function methods($route)
    {
        if (in_array($route, ['site/logout', 'conversation/send-message', 'room-booking/get-available-rooms'], true)) {
            return ['POST'];
        }
        return self::forms($route) ? ['GET', 'POST'] : ['GET'];
    }

    public static function query($route)
    {
        return [
            'site/verify-email' => ['token' => 'string'],
            'site/get-chairs' => ['faculty_id' => 'integer'],
            'education/education-programs' => ['id' => 'integer'],
            'admission/education-programs' => ['id' => 'integer'],
            'news/index' => ['category' => 'integer', 'page' => 'integer'],
            'announcements/index' => ['page' => 'integer'],
            'event/index' => ['date' => 'string', 'page' => 'integer'],
            'library/module' => ['year' => 'integer'],
            'university/faculties' => ['education_level' => 'integer'],
            'education/educational-program' => ['is_remote' => 'integer'],
            'education/schedules' => ['level' => 'integer', 'faculty-list' => 'integer'],
            'student/communications' => ['conversationId' => 'integer'],
            'lecturers/communications' => ['conversationId' => 'integer'],
            'lecturers/personal-dashboard' => ['request_id' => 'integer'],
            'contact/index' => ['contact' => 'string'],
        ][$route] ?? [];
    }

    public static function model($class)
    {
        $model = new $class();
        if ($model instanceof \common\models\LoginForm) {
            $model->scenario = $model::SCENARIO_TYPE_REQUIRED;
        }
        return $model;
    }

    public static function inputFields($model)
    {
        $excluded = ['id', 'user_id', 'event_id', 'created_at', 'updated_at', 'status', 'lang'];
        if ($model instanceof \frontend\models\JournalContactForm) {
            $excluded[] = 'file';
        }
        return array_values(array_diff($model->safeAttributes(), $excluded));
    }
}
