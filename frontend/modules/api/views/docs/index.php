<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ASUE API documentation</title>
    <link rel="stylesheet" href="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui.css">
</head>
<body>
<div id="swagger-ui"></div>
<script src="https://unpkg.com/swagger-ui-dist@5.17.14/swagger-ui-bundle.js"></script>
<script>
SwaggerUIBundle({
    url: './openapi.json',
    dom_id: '#swagger-ui',
    deepLinking: true,
    withCredentials: true,
    validatorUrl: null,
    requestInterceptor: async function (request) {
        const method = (request.method || 'GET').toUpperCase();
        if (!['GET', 'HEAD', 'OPTIONS'].includes(method)) {
            const response = await fetch('./csrf', {credentials: 'same-origin'});
            if (!response.ok) throw new Error('Unable to obtain CSRF token');
            const data = await response.json();
            request.headers = request.headers || {};
            request.headers['X-CSRF-Token'] = data.csrfToken;
        }
        return request;
    }
});
</script>
</body>
</html>
