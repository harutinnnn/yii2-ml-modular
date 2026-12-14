For request examples, authentication, file uploads, endpoint tables, and errors,
see the [API usage guide](API_USAGE.md).

API v1 mirrors frontend routes: prepend `/api/v1` to the existing URL, for example
`GET /api/v1/en/news?category=1&page=2`. Languages: `am`, `ru`, `en`.

- Swagger UI: `/api/v1/docs` (loads pinned Swagger UI assets from unpkg).
- OpenAPI JSON: `/api/v1/openapi.json`.
- Session and CSRF token: `GET /api/v1/csrf`; retain cookies and send the returned
  token as `X-CSRF-Token` on POST. Swagger handles this automatically.

POST uses the original form name as the JSON object key:

```json
{"LoginForm":{"email":"user@example.com","password":"password","usertype":"student","rememberMe":true}}
```

Other examples: `ContactForm`, `AdmissionForm`, `BookingForm`,
`EventUserRegistration`, `AdvancedSearchForm`, `ConversationForm`.
The OpenAPI schema lists active fields and required fields from existing validators.
Submit exactly one form per request. Files require multipart fields such as
`JournalContactForm[uploadFile]` or `ConversationForm[files][]`.
Server-owned IDs and timestamps are removed from input.

View actions return `success`, `data`, `page`, `errors`, and `messages`.
`data` contains view parameters; `page` includes CMS content and the current menu.
Existing JSON actions retain their result in `data`, or their existing `success`
response. Successful POST redirects become JSON with `data.redirect` and flash
messages. Validation errors return 422; authentication 401; authorization 403;
unsupported methods 405. Framework exceptions use Yii's JSON error format.
Passwords, credentials, passport details, and private user profile fields are
excluded from serialization. API responses containing page data are not cached.

Supporting dropdowns: `/{language}/get-chairs?faculty_id=...`,
`/{language}/education/education-programs?id=...`, and
`/{language}/admission/education-programs?id=...`.

Existing models/controllers are reused unchanged, including their business rules.
The lecturer dashboard currently requires `administrative_staff`, matching its
existing controller. `ApplicationsAndInquiriesForm` POST returns 501 because its
existing `save()` stops at `dd()`. Existing mail/database configuration is required.
The diagnostic `email-test` action is excluded.

Run the focused HTTP checks against a running local site with PowerShell 7:

```powershell
./frontend/tests/api-smoke.ps1 -BaseUrl http://asue.local
```
