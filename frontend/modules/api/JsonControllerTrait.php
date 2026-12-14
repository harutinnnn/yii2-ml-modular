<?php

namespace frontend\modules\api;

use Yii;
use yii\web\BadRequestHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UnauthorizedHttpException;

/** Reuses frontend actions, replacing view rendering with a JSON representation. */
trait JsonControllerTrait
{
    public function createAction($id)
    {
        return Contract::allows($this->id . '/' . ($id ?: 'index')) ? parent::createAction($id) : null;
    }

    public function beforeAction($action)
    {
        $response = Yii::$app->response;
        $response->format = Response::FORMAT_JSON;
        $response->headers->set('Cache-Control', 'no-store');
        $request = Yii::$app->request;
        $request->parsers['application/json'] = \yii\web\JsonParser::class;
        $route = $this->id . '/' . $action->id;
        if ($route === 'site/get-chairs') {
            // The existing dropdown action only accepts AJAX requests.
            $request->headers->set('X-Requested-With', 'XMLHttpRequest');
        }
        $methods = Contract::methods($route);
        if (!in_array($request->method, $methods, true)) {
            $response->headers->set('Allow', implode(', ', $methods));
            throw new MethodNotAllowedHttpException('Allowed methods: ' . implode(', ', $methods));
        }
        if (in_array($this->id, ['student', 'lecturers', 'conversation'], true)) {
            if (Yii::$app->user->isGuest) {
                throw new UnauthorizedHttpException('Login is required.');
            }
            $role = Yii::$app->session->get('userType');
            $required = $this->id === 'student' ? \common\components\UserRoles::STUDENT : \common\components\UserRoles::ADMINISTRATIVE_STAFF;
            if ($this->id !== 'conversation' && $role !== $required) {
                throw new ForbiddenHttpException('Your role cannot access this resource.');
            }
        }
        if ($request->isPost) {
            $body = $request->getBodyParams();
            if (!is_array($body)) {
                throw new BadRequestHttpException('The request body must be an object.');
            }
            if (isset($body['ApplicationsAndInquiriesForm'])) {
                // The existing save() terminates with dd(); do not execute it through the API.
                throw new \yii\web\HttpException(501, 'Applications and inquiries submission is not implemented in the existing form.');
            }
            $forms = Contract::forms($route);
            $submitted = 0;
            foreach ($forms as $class) {
                $model = Contract::model($class);
                $name = $model->formName();
                if (!isset($body[$name])) {
                    continue;
                }
                if (!is_array($body[$name])) {
                    throw new BadRequestHttpException($name . ' must be an object.');
                }
                $body[$name] = array_intersect_key($body[$name], array_flip(Contract::inputFields($model)));
                ++$submitted;
            }
            // Multipart file-only inputs are accompanied by the other required form fields.
            if ($forms && $submitted !== 1) {
                throw new BadRequestHttpException('Submit exactly one named form object documented for this endpoint.');
            }
            $request->setBodyParams($body);
            if ($route === 'room-booking/get-available-rooms') {
                foreach (['dateFilter', 'timeFilter', 'durationFilter'] as $field) {
                    if (!isset($body[$field]) || !is_scalar($body[$field])) {
                        throw new BadRequestHttpException($field . ' is required.');
                    }
                }
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $body['dateFilter'])
                    || !preg_match('/^\d{2}:\d{2}(?::\d{2})?$/', (string) $body['timeFilter'])
                    || !is_numeric($body['durationFilter']) || $body['durationFilter'] <= 0) {
                    throw new BadRequestHttpException('Provide a date, time and positive duration.');
                }
            }
        }
        return parent::beforeAction($action);
    }

    public function render($view, $params = [])
    {
        if (Yii::$app->response->data !== null) {
            return Yii::$app->response;
        }
        $errors = [];
        foreach ($params as $value) {
            if ($value instanceof \yii\base\Model && $value->hasErrors()) {
                $errors[$value->formName()] = $value->getErrors();
            }
        }
        if ($errors) {
            Yii::$app->response->statusCode = 422;
        }
        return ['success' => !$errors, 'data' => $params, 'errors' => (object) $errors,
            'page' => ['content' => $this->pageData['content'] ?? null,
                'menu' => $this->pageData['menuObj'] ?? null,
                'sideMenuList' => $this->pageData['sideMenuList'] ?? []],
            'messages' => Yii::$app->session->getAllFlashes()];
    }

    public function renderPartial($view, $params = [])
    {
        return $this->render($view, $params);
    }

    public function redirect($url, $statusCode = 302)
    {
        $target = \yii\helpers\Url::to($url);
        if (preg_match('~/(?:site/)?login(?:[?/#]|$)~', $target)) {
            if (Yii::$app->user->isGuest) {
                throw new UnauthorizedHttpException('Login is required.');
            }
            throw new ForbiddenHttpException('Your role cannot access this resource.');
        }
        if (!Yii::$app->request->isPost && $this->action && !in_array($this->action->id, ['verify-email', 'login'], true)) {
            throw new NotFoundHttpException('Resource not found.');
        }
        $response = Yii::$app->response;
        $response->format = Response::FORMAT_JSON;
        $response->data = ['success' => true, 'data' => ['redirect' => $target], 'errors' => (object) [],
            'messages' => Yii::$app->session->getAllFlashes()];
        return $response;
    }

    public function afterAction($action, $result)
    {
        $result = parent::afterAction($action, $result);
        $response = Yii::$app->response;
        if ($result instanceof Response) {
            $result->data = Serializer::normalize($result->data);
            return $result;
        }
        $result = Serializer::normalize($result);
        if (!is_array($result) || !array_key_exists('success', $result)) {
            $result = ['success' => true, 'data' => $result, 'errors' => (object) []];
        }
        if (($result['success'] ?? true) === false && $response->statusCode === 200) {
            $response->statusCode = 422;
        }
        return $result;
    }
}
