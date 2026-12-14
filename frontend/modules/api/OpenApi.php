<?php

namespace frontend\modules\api;

use Yii;
use yii\validators\BooleanValidator;
use yii\validators\CompareValidator;
use yii\validators\DateValidator;
use yii\validators\EmailValidator;
use yii\validators\FileValidator;
use yii\validators\NumberValidator;
use yii\validators\RequiredValidator;
use yii\validators\StringValidator;

class OpenApi
{
    public static function build()
    {
        $config = require Yii::getAlias('@frontend/config/main.php');
        $paths = [];
        $routes = [];
        foreach (array_merge(Contract::SUPPORTING_ROUTES, $config['components']['urlManager']['rules']) as $pattern => $route) {
            if (!is_string($route)) {
                continue;
            }
            foreach (self::expandPattern($pattern) as $expanded) {
                $routes[] = [$expanded, $route];
            }
        }
        foreach ($routes as [$pattern, $route]) {
            $route = strpos($route, '/') === false ? $route . '/index' : $route;
            if (!Contract::allows($route)) {
                continue;
            }
            $parameters = [];
            $path = '/' . preg_replace_callback('/<([\w-]+)(?::([^>]+))?>/', function ($match) use (&$parameters) {
                $name = $match[1];
                $pattern = trim($match[2] ?? '', '()');
                $schema = ['type' => strpos($pattern, '\\d') !== false ? 'integer' : 'string'];
                if ($name === 'language') {
                    $schema['enum'] = ['en', 'ru', 'am'];
                } elseif (preg_match('/^[a-z-]+(?:\|[a-z-]+)+$/', $pattern)) {
                    $schema['enum'] = explode('|', $pattern);
                }
                $parameters[] = ['name' => $name, 'in' => 'path', 'required' => true, 'schema' => $schema];
                return '{' . $name . '}';
            }, $pattern);
            foreach (Contract::query($route) as $name => $type) {
                $parameters[] = ['name' => $name, 'in' => 'query', 'required' => $name === 'token', 'schema' => ['type' => $type]];
            }
            foreach (Contract::methods($route) as $method) {
                $operation = ['tags' => [explode('/', $route)[0]], 'summary' => $route,
                    'operationId' => str_replace(['/', '-'], '_', $route) . '_' . strtolower($method) . '_' . substr(md5($path), 0, 8),
                    'parameters' => $parameters,
                    'responses' => self::responses()];
                if (in_array(explode('/', $route)[0], ['student', 'lecturers', 'conversation'], true) || $route === 'site/logout') {
                    $operation['security'] = [['session' => []]];
                }
                if ($method === 'POST') {
                    $operation['parameters'][] = ['name' => 'X-CSRF-Token', 'in' => 'header', 'required' => false,
                        'schema' => ['type' => 'string'], 'description' => 'Get token and session cookies from GET /csrf first. Required unless the body contains the CSRF parameter. Swagger adds this header automatically.'];
                    $operation['requestBody'] = self::body($route);
                }
                // Preserve routing precedence where two frontend patterns normalize to one path.
                if (!isset($paths[$path][strtolower($method)])) {
                    $paths[$path][strtolower($method)] = $operation;
                }
            }
        }
        $paths['/csrf']['get'] = ['summary' => 'Create a session and obtain a CSRF token', 'tags' => ['session'], 'responses' => self::responses()];
        return ['openapi' => '3.0.3', 'info' => ['title' => 'ASUE Frontend API', 'version' => '1.0.0',
            'description' => 'Frontend routes exposed as JSON. Uses existing session authentication and form validation. '
                . 'POST bodies contain exactly one named form object. Files use multipart bracket field names. '
                . 'ApplicationsAndInquiriesForm submission is unavailable (501) because the existing save() contains dd(). '
                . 'Existing frontend business logic and role restrictions apply.'],
            'servers' => [['url' => rtrim(Yii::$app->request->baseUrl, '/') . '/api/v1']], 'paths' => $paths,
            'components' => ['securitySchemes' => ['session' => ['type' => 'apiKey', 'in' => 'cookie', 'name' => 'advanced-frontend']]]];
    }

    private static function expandPattern($pattern)
    {
        // Different finite type patterns can share a placeholder but target different actions.
        if (!preg_match('/<(?:type|documentType):\(?([a-z|-]+)\)?>/', $pattern, $match)) {
            return [$pattern];
        }
        $result = [];
        foreach (explode('|', $match[1]) as $value) {
            foreach (self::expandPattern(str_replace($match[0], $value, $pattern)) as $expanded) {
                $result[] = $expanded;
            }
        }
        return $result;
    }

    private static function responses()
    {
        $responses = [];
        foreach ([200 => 'Result', 400 => 'Invalid request or CSRF token', 401 => 'Login required',
            403 => 'Access denied', 404 => 'Resource not found', 405 => 'Method not allowed', 422 => 'Validation errors', 500 => 'Server error'] as $code => $description) {
            $responses[$code] = ['description' => $description, 'content' => ['application/json' => ['schema' => ['type' => 'object']]]];
        }
        return $responses;
    }

    private static function body($route)
    {
        if ($route === 'room-booking/get-available-rooms') {
            $schema = ['type' => 'object', 'required' => ['dateFilter', 'timeFilter', 'durationFilter'], 'properties' => [
                'dateFilter' => ['type' => 'string', 'example' => '2026-12-15'],
                'timeFilter' => ['type' => 'string', 'example' => '10:00'],
                'durationFilter' => ['type' => 'integer', 'minimum' => 1]]];
            return ['required' => true, 'content' => ['application/json' => ['schema' => $schema]]];
        }
        $json = [];
        $multipart = [];
        foreach (Contract::forms($route) as $class) {
            $model = Contract::model($class);
            $fields = [];
            $required = [];
            foreach (Contract::inputFields($model) as $field) {
                $schema = ['type' => 'string'];
                foreach ($model->getActiveValidators($field) as $validator) {
                    if ($validator instanceof RequiredValidator && !$validator->when) {
                        $required[] = $field;
                        if ($validator->requiredValue !== null) {
                            $schema['enum'] = [$validator->requiredValue];
                            $schema['type'] = is_int($validator->requiredValue) ? 'integer' : 'string';
                        }
                    } elseif ($validator instanceof NumberValidator) {
                        $schema['type'] = $validator->integerOnly ? 'integer' : 'number';
                        if ($validator->min !== null) { $schema['minimum'] = $validator->min; }
                        if ($validator->max !== null) { $schema['maximum'] = $validator->max; }
                    } elseif ($validator instanceof BooleanValidator) {
                        $schema['type'] = 'boolean';
                    } elseif ($validator instanceof EmailValidator) {
                        $schema['format'] = 'email';
                    } elseif ($validator instanceof CompareValidator && $validator->compareValue !== null && $validator->operator === '==') {
                        $schema['enum'] = [$validator->compareValue];
                        $schema['type'] = is_int($validator->compareValue) ? 'integer' : 'string';
                    } elseif ($validator instanceof DateValidator) {
                        $schema['description'] = 'Expected format: ' . $validator->format;
                        if ($validator->format === 'php:Y-m-d') {
                            $schema['format'] = 'date';
                        } elseif ($validator->format === 'php:Y-m-d\\TH:i') {
                            $schema['example'] = '2026-12-15T10:00';
                        }
                    } elseif ($validator instanceof StringValidator) {
                        if ($validator->min !== null) { $schema['minLength'] = $validator->min; }
                        if ($validator->max !== null) { $schema['maxLength'] = $validator->max; }
                    } elseif ($validator instanceof FileValidator) {
                        $schema = ['type' => 'string', 'format' => 'binary',
                            'description' => 'Allowed extensions: ' . implode(', ', (array) $validator->extensions)];
                        if (!$validator->skipOnEmpty && !$validator->when) { $required[] = $field; }
                        if ($validator->maxFiles > 1) {
                            $schema = ['type' => 'array', 'items' => $schema, 'maxItems' => $validator->maxFiles];
                        }
                    }
                }
                $fields[$field] = $schema;
            }
            $name = $model->formName();
            $object = ['type' => 'object', 'properties' => $fields];
            if ($required) { $object['required'] = array_values(array_unique($required)); }
            $json[] = ['type' => 'object', 'required' => [$name], 'properties' => [$name => $object]];
            $flat = [];
            foreach ($fields as $field => $schema) {
                $flat[$name . '[' . $field . ']' . (($schema['type'] ?? '') === 'array' ? '[]' : '')] = $schema;
            }
            $flatObject = ['type' => 'object', 'properties' => $flat];
            if ($required) { $flatObject['required'] = array_map(function ($field) use ($name) { return $name . '[' . $field . ']'; }, array_values(array_unique($required))); }
            $multipart[] = $flatObject;
        }
        if (!$json) {
            return ['required' => false, 'content' => ['application/json' => ['schema' => ['type' => 'object']]]];
        }
        return ['required' => true, 'content' => [
            'application/json' => ['schema' => count($json) === 1 ? $json[0] : ['oneOf' => $json]],
            'multipart/form-data' => ['schema' => count($multipart) === 1 ? $multipart[0] : ['oneOf' => $multipart]],
        ]];
    }
}
