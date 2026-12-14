<?php

namespace frontend\modules\api;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UrlRuleInterface;

/** Mirrors only the explicitly configured frontend routes under /api/v1. */
class UrlRule extends \yii\base\BaseObject implements UrlRuleInterface
{
    public function parseRequest($manager, $request)
    {
        $path = $request->getPathInfo();
        if ($path !== 'api' && strpos($path, 'api/') !== 0) {
            return false;
        }
        Yii::$app->response->format = Response::FORMAT_JSON;
        if (in_array($path, ['api/v1/docs', 'api/v1/openapi.json', 'api/v1/csrf'], true)) {
            $actions = ['docs' => 'index', 'openapi.json' => 'spec', 'csrf' => 'csrf'];
            return ['api/docs/' . $actions[basename($path)], []];
        }
        if (strpos($path, 'api/v1/') !== 0) {
            throw new NotFoundHttpException('Unknown API version.');
        }
        $frontendPath = substr($path, strlen('api/v1/'));
        // A clone keeps the real URL intact for refresh(), uploads and CSRF checks.
        $frontendRequest = clone $request;
        $frontendRequest->setPathInfo($frontendPath);
        $rules = [];
        foreach (Contract::SUPPORTING_ROUTES as $pattern => $route) {
            $rules[] = new \yii\web\UrlRule(['pattern' => $pattern, 'route' => $route]);
        }
        foreach (array_merge($rules, $manager->rules) as $rule) {
            if ($rule instanceof self) {
                continue;
            }
            $result = $rule->parseRequest($manager, $frontendRequest);
            if ($result === false) {
                continue;
            }
            [$route, $params] = $result;
            $route = strpos($route, '/') === false ? $route . '/index' : $route;
            if (!Contract::allows($route)) {
                throw new NotFoundHttpException('This route is not available in the API.');
            }
            // MyController uses pathInfo to select menus and page content.
            $request->setPathInfo($frontendPath);
            return ['api/' . $route, $params];
        }
        throw new NotFoundHttpException('API endpoint not found.');
    }

    public function createUrl($manager, $route, $params)
    {
        return false;
    }
}
