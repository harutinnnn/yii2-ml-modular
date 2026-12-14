# ASUE API usage guide

## URLs and conventions

| Resource | Local URL |
| --- | --- |
| Base URL | `http://asue.local/api/v1` |
| Swagger UI | <http://asue.local/api/v1/docs> |
| OpenAPI specification | <http://asue.local/api/v1/openapi.json> |
| CSRF token | <http://asue.local/api/v1/csrf> |

Most endpoints use `/{language}/...`, where `language` is `am`, `ru`, or `en`.
For example, frontend `/en/news` becomes API `/api/v1/en/news`.
Use the public URL paths in this guide or Swagger; internal controller names are
not interchangeable with these URLs.

Responses are JSON except the Swagger HTML page. Send JSON bodies with
`Content-Type: application/json`. For uploads, use `multipart/form-data`.
Replace sample IDs, slugs, credentials, and file paths with real values.

## Quick start with PowerShell 7

Read public data without signing in:

```powershell
$apiBase = 'http://asue.local/api/v1'
$news = Invoke-RestMethod "$apiBase/en/news?page=1"
$news.data.news
$news.data.pagination
```

To sign in, first obtain a CSRF token and keep the cookies from that request:

```powershell
$csrf = Invoke-RestMethod "$apiBase/csrf" -SessionVariable apiSession
$loginBody = @{
    LoginForm = @{
        email = 'student@example.com'
        password = 'YOUR_PASSWORD'
        usertype = 'student'
        rememberMe = $true
    }
} | ConvertTo-Json -Depth 5

$login = Invoke-RestMethod "$apiBase/en/login" `
    -Method Post -ContentType 'application/json' -Body $loginBody `
    -WebSession $apiSession -Headers @{ 'X-CSRF-Token' = $csrf.csrfToken }

$dashboard = Invoke-RestMethod "$apiBase/en/student/student-personal-dashboard" `
    -WebSession $apiSession
$dashboard.data
```

Use an existing account with the requested role. These examples do not create an
account. HTTP errors from `Invoke-RestMethod` throw; inspect their JSON response
body for validation or authorization details.

## Authentication and CSRF

Authentication uses the existing frontend session cookies. There is no bearer
token login endpoint. The session cookie is named `advanced-frontend`.

1. Call `GET /csrf` and retain all response cookies.
2. Submit `POST /{language}/login` with one `LoginForm` object and the returned
   `csrfToken` in the `X-CSRF-Token` header.
3. Send the same cookies on subsequent requests.
4. For each POST, obtain a current token using the same cookie session. This also
   handles token changes after login or logout.

The CSRF response contains `csrfParam` and `csrfToken`. As an alternative to the
header, the token can be supplied in the body using the returned parameter name
(currently `_csrf-frontend`). Keep it outside the named form object.

`LoginForm` requires `email`, `password`, and `usertype`; `rememberMe` is optional.
Student routes require the `student` role. Lecturer routes currently require
`administrative_staff`, matching the existing frontend controller. Sending messages
requires login and membership in the selected conversation.

To log out:

```powershell
$csrf = Invoke-RestMethod "$apiBase/csrf" -WebSession $apiSession
Invoke-RestMethod "$apiBase/en/logout" -Method Post `
    -WebSession $apiSession -Headers @{ 'X-CSRF-Token' = $csrf.csrfToken }
```

Swagger automatically obtains a CSRF token before unsafe requests. Open Swagger on
the same origin as the API. The browser examples below also assume the same origin;
cross-origin access requires separate server configuration.

## Browser JavaScript client

This helper handles cookies, CSRF, JSON, multipart bodies, and HTTP errors:

```javascript
const apiBase = '/api/v1';

async function apiRequest(path, { method = 'GET', body } = {}) {
    method = method.toUpperCase();
    const headers = { Accept: 'application/json' };
    if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {
        const tokenResponse = await fetch(`${apiBase}/csrf`, {
            credentials: 'same-origin'
        });
        if (!tokenResponse.ok) throw new Error('Unable to obtain CSRF token');
        const { csrfToken } = await tokenResponse.json();
        headers['X-CSRF-Token'] = csrfToken;
    }
    if (body !== undefined && !(body instanceof FormData)) {
        headers['Content-Type'] = 'application/json';
        body = JSON.stringify(body);
    }
    const response = await fetch(`${apiBase}${path}`, {
        method, headers, body, credentials: 'same-origin'
    });
    const result = await response.json();
    if (!response.ok || result.success === false) {
        const error = new Error(result.message || JSON.stringify(result.errors || result));
        error.status = response.status;
        error.result = result;
        throw error;
    }
    return result;
}

const news = await apiRequest('/en/news?category=1&page=1');
const search = await apiRequest('/en/search', {
    method: 'POST',
    body: { AdvancedSearchForm: { searchText: 'economics', category: 'news' } }
});
```

Inspect `error.status` and `error.result.errors` when handling a failed request.

## Request bodies and examples

Send exactly one named form object per POST. The object name is case-sensitive.
An empty body or an unsupported form name returns `400`. Server-owned fields such
as `id`, `user_id`, `event_id`, timestamps, `status`, and `lang` are removed from
named form input; the current user and route supply the relevant values.

### Contact message

`POST /en/contact`:

```json
{
  "ContactForm": {
    "name": "Example User",
    "email": "user@example.com",
    "subject": "Admission question",
    "body": "Please send more information."
  }
}
```

All four fields are required. A valid submission sends mail through the existing
frontend logic.

### Online admission application

`POST /en/online-application`:

```json
{
  "AdmissionForm": {
    "name": "Example",
    "surname": "Applicant",
    "contact_email": "applicant@example.com",
    "phone": "+37400000000",
    "education_level": 1,
    "educational_programs": 1,
    "dob": "2005-06-15",
    "consent_processing_personal_data": 1
  }
}
```

All shown fields are required. Use real education level and program IDs. The email
must satisfy the existing uniqueness validator. Obtain programs with
`GET /en/admission/education-programs?id={educationLevelId}`.

### Event registration

`POST /en/events/registration/{eventId}`:

```json
{
  "EventUserRegistration": {
    "first_name": "Example",
    "last_name": "User",
    "email": "user@example.com",
    "phone": "+37400000000",
    "consent_to_the_processing_of_my_personal_data": 1
  }
}
```

All shown fields are required. The event ID comes from the URL.

### Room availability and booking

`POST /en/get-available-rooms` uses a flat JSON body instead of a form object:

```json
{"dateFilter":"2026-12-15","timeFilter":"10:00","durationFilter":2}
```

The duration is a positive number of hours. To request a booking, send
`POST /en/hall-classroom-booking`:

```json
{
  "BookingForm": {
    "room_id": 1,
    "book_owner": "Example User",
    "purpose_of_use_or_name": "Seminar",
    "date_start": "2026-12-15T10:00",
    "date_end": "2026-12-15T12:00",
    "equipment": "Projector"
  }
}
```

`equipment` is optional. Booking dates use local `YYYY-MM-DDTHH:mm` format.
Availability is subject to existing booking rules. The separate
`GET /en/room-book-times/{roomId}` endpoint returns slots for the current date.

### Messages

After login, use `POST /en/send-message`:

```json
{"ConversationForm":{"conversationId":1,"message":"Hello, I have a question."}}
```

The message must contain 3–255 characters. Use multipart requests to attach files.

## File uploads

Use bracketed field names. Do not manually set `Content-Type` when sending browser
`FormData`; the browser adds the required multipart boundary.

Example journal submission using the JavaScript helper above:

```javascript
const form = new FormData();
form.append('JournalContactForm[full_name]', 'Example Author');
form.append('JournalContactForm[email]', 'author@example.com');
form.append('JournalContactForm[orcid]', '0000-0002-1825-0097');
form.append('JournalContactForm[article_title]', 'Article title');
form.append('JournalContactForm[language]', 'en');
form.append('JournalContactForm[accept]', '1');
form.append('JournalContactForm[uploadFile]', fileInput.files[0]);
const result = await apiRequest('/en/journals/contact/REAL_JOURNAL_SLUG', {
    method: 'POST', body: form
});
```

Here `fileInput` is your application's file input element. All shown journal fields,
including the upload, are required. Accepted extensions: `pdf`, `doc`, `docx`.

| Form field | Extensions | Limits |
| --- | --- | --- |
| `JournalContactForm[uploadFile]` | pdf, doc, docx | One file; PHP/server upload limits also apply |
| `ConversationForm[files][]` | jpg, jpeg, png, pdf, doc, docx, xls, xlsx | Up to 10 files, 10 MB each |
| `ScientificPortfolioForm[file]` | pdf, doc, docx, jpg, jpeg, png | One file, 10 MB |

For conversation uploads, include `ConversationForm[conversationId]` and
`ConversationForm[message]` as text fields, then append each attachment under
`ConversationForm[files][]`.

## Endpoint reference

Paths below are relative to `/api/v1`. Replace `{language}` with an allowed language.
Swagger contains the complete generated route list and field constraints.

### Public data

| Method | Path | Query parameters / purpose |
| --- | --- | --- |
| GET | `/{language}` | Homepage |
| GET | `/{language}/news` | `category`, `page` |
| GET | `/{language}/news/{slug}` | News detail |
| GET | `/{language}/announcements` | `page` |
| GET | `/{language}/announcements/{slug}` | Announcement detail |
| GET | `/{language}/events` | `date` (`YYYY-MM-DD`), `page` |
| GET | `/{language}/events/view/{id}` | Event detail |
| GET | `/{language}/events/get-calendar/{year}/{month}` | Calendar dates |
| GET | `/{language}/digital-library` | Library overview |
| GET | `/{language}/digital-library/{moduleSlug}` | `year` |
| GET | `/{language}/conferences-and-seminars` | Conference list |
| GET | `/{language}/conferences-and-seminars-view/{id}` | Conference detail |
| GET | `/{language}/about-the-university/faculties` | `education_level` |
| GET | `/{language}/about-the-university/faculties/{id}` | Faculty detail |
| GET | `/{language}/about-the-university/chairs` | Chair list |
| GET | `/{language}/about-the-university/chair/{id}` | Chair detail |
| GET | `/{language}/education` | Educational programs |
| GET | `/{language}/education/program/{id}` | Program detail |
| GET | `/{language}/education/bachelors-programs` | `is_remote` |
| GET | `/{language}/education/masters-programs` | `is_remote` |
| GET | `/{language}/education/phd-programs` | `is_remote`; resolves to program list |
| GET | `/{language}/class-schedules` | `level`, `faculty-list` |
| GET | `/{language}/education/bachelors-degree` | `level`, `faculty-list` |
| GET | `/{language}/education/masters-degree` | `level`, `faculty-list` |
| GET | `/{language}/education/exam-schedules` | Exam schedules |
| GET | `/{language}/education/video-lectures` | Video lectures |
| GET | `/{language}/admissions` | Admission overview |
| GET | `/{language}/student-life` | Student life |
| GET | `/{language}/journals` | Journal list |
| GET | `/{language}/journals/detail/{slug}` | Journal detail |
| GET | `/{language}/journals/number/{number}/{slug}` | Journal issue |
| GET | `/{language}/journals/article/{number}/{articleId}/{slug}` | Article detail |
| GET | `/{language}/get-chairs` | `faculty_id` |
| GET | `/{language}/education/education-programs` | `id` = education level ID |
| GET | `/{language}/admission/education-programs` | `id` = education level ID |

Additional configured university pages, journal archives, author instructions,
admission information, and CMS paths are available through their frontend URLs
with the `/api/v1` prefix. Explicit routes take precedence over CMS wildcard routes.
The existing duplicate `education/phd-programs` pattern resolves to educational
programs; use `class-schedules` to access schedules.

### Forms and accounts

GET on a form endpoint returns its page data and form state; POST submits it.

| Methods | Path | POST object / access |
| --- | --- | --- |
| GET, POST | `/{language}/login` | `LoginForm` |
| POST | `/{language}/logout` | No form object; login required |
| GET, POST | `/{language}/forgot-password` | `PasswordResetRequestForm` with `email` |
| GET | `/verify-email` | Required query parameter `token`; no language prefix |
| GET, POST | `/{language}/contact` | `ContactForm` |
| GET, POST | `/{language}/search` | `AdvancedSearchForm`: optional `searchText`, `category` |
| GET, POST | `/{language}/online-application` | `AdmissionForm` |
| GET, POST | `/{language}/events/registration/{eventId}` | `EventUserRegistration` |
| GET, POST | `/{language}/hall-classroom-booking` | `BookingForm` |
| POST | `/{language}/get-available-rooms` | Flat availability object |
| GET, POST | `/{language}/journals/contact/{slug}` | `JournalContactForm`, multipart upload |
| POST | `/{language}/send-message` | `ConversationForm`; conversation member |
| GET, POST | `/{language}/student/student-personal-dashboard` | `StudentDataForm` or `ScientificPortfolioForm`; student |
| GET | `/{language}/student/communications` | Optional `conversationId`; student |
| GET | `/{language}/student/notifications` | Student |
| GET, POST | `/{language}/lecturer/personal-dashboard` | `TeacherDataForm` or `ArticlesAndBooksRequests`; administrative staff; optional `request_id` |
| GET | `/{language}/lecturer/communications` | Optional `conversationId`; administrative staff |
| GET | `/{language}/lecturer/notifications` | Administrative staff |

`StudentDataForm` requires `first_name`, `last_name`, `dob`, `passport_details`,
`phone`, `email`, and `contact_email`. `TeacherDataForm` additionally requires
`middle_name`, `teacher_position`, `teacher_academic_degree`,
`teacher_language_proficiency`, `teacher_work_experience`, `teacher_certificates`,
and `teacher_subjects_taught`. Dates of birth use `YYYY-MM-DD`.

`ArticlesAndBooksRequests` requires `title`, `authors`, and `publication_year`.
Optional inputs are `magazine_publisher`, `publication_link`, `doi`, `type`, and
`base`. `ScientificPortfolioForm` requires `job_title`, `type`, and `content_type`;
`file_or_url` is conditionally required for URL content, and file content needs an
upload. Use the values supported by the existing frontend form and validators.

## Response formats

View-backed endpoints return an envelope such as:

```json
{
  "success": true,
  "data": {
    "news": [],
    "pagination": {"page":1,"pageSize":10,"totalCount":0,"pageCount":0}
  },
  "errors": {},
  "page": {"content":null,"menu":null,"sideMenuList":[]},
  "messages": []
}
```

The example illustrates the shape; page size, counts, and fields depend on the
endpoint. Page numbers are 1-based. Do not assume that every collection endpoint
supports a custom page size. Forms in `data` contain `attributes` and `errors`.
Translated records include `translations` when supported by their model.

Successful POST redirects become JSON containing `data.redirect` and flash
`messages`. The redirect can point to a frontend page; API clients decide whether
to navigate. A `200` response represents the existing action's result; it does not
guarantee that a new database record was created.

Existing JSON actions may return just `success`, `data`, and `errors`, or retain
their original fields. In particular, sending a message uses `success`, `message`,
`messageObj`, and `errors`. Clients should not require `page` on every response.

Validation failure example (`422`):

```json
{
  "success": false,
  "data": {},
  "errors": {"ContactForm":{"email":["Email is not a valid email address."]}},
  "page": {"content":null,"menu":null,"sideMenuList":[]},
  "messages": []
}
```

Actual validation responses also contain the returned page/form data. Framework
exceptions use Yii's JSON error shape, for example:

```json
{"name":"Unauthorized","message":"Login is required.","code":0,"status":401}
```

Additional error fields may appear in development mode.

| HTTP status | Meaning / client action |
| --- | --- |
| 200 | Inspect `success` and the returned result |
| 400 | Invalid body, missing form object, or invalid/missing CSRF token |
| 401 | Sign in and retain the session cookies |
| 403 | Account role cannot access this resource |
| 404 | Resource or API route not found |
| 405 | Use a method from the `Allow` response header |
| 422 | Display form validation errors |
| 500 | Existing server, database, or mail operation failed |
| 501 | Existing applications/inquiries submission is unavailable |

## Current limitations and troubleshooting

- Existing models and frontend controllers are reused unchanged. Their validation,
  business behavior, and database/mail configuration apply to API requests.
- `ApplicationsAndInquiriesForm` submissions return `501` because the existing
  form's `save()` contains `dd()`.
- Passwords, credential fields, passport details, and private user record fields
  are excluded from serialization. Some required write-only fields therefore
  cannot be recovered from a GET response.
- The diagnostic `email-test` action is excluded from the API.
- Swagger UI loads pinned assets from unpkg, so displaying the UI requires access
  to that CDN. The JSON API and specification are served locally.
- If Swagger shows an old JavaScript error, refresh with `Ctrl+F5`.
- For CSRF errors, obtain a new token while keeping the same cookies. Do not mix
  tokens from one session with cookies from another.
- For `401` after login, confirm that the client retains response cookies. For
  `403`, check the account's assigned role and the `usertype` used at login.

## Verification commands

From the repository root:

```powershell
./frontend/tests/api-smoke.ps1 -BaseUrl http://asue.local
node --test frontend/tests/swagger-ui.test.cjs
& C:/OSPanelNew/modules/PHP-8.5/php.exe vendor/bin/phpunit `
    --bootstrap frontend/tests/_bootstrap.php frontend/tests/unit/api/ApiTest.php
```

The HTTP smoke script uses public reads and invalid form submissions; it does not
create or update business records. Successful authenticated writes and mail delivery
need separate testing with an appropriate account and configured services.
