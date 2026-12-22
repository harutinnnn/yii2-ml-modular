<?php

namespace common\models;

use common\components\I18n;
use yii\base\DynamicModel;
use yii\base\InvalidConfigException;

class EventRegistrationDynamicModel extends DynamicModel
{
    private $_fieldLabels = [];

    const SCENARIO_REGISTER = 'register';
    public $consent_to_the_processing_of_my_personal_data = null;

    /**
     * $fields is a list of database field definitions.
     * Choice options must be an array of value => label pairs.
     */
    public function __construct(array $fields = [], $config = [])
    {
        parent::__construct([], $config);

        foreach ($fields as $field) {
            $name = $field['name'] ?? '';
            $type = $field['type'] ?? 'text';
            $required = !empty($field['required']);

            if (!is_string($name)
                || !preg_match('/^[a-z][a-z0-9_]{0,49}$/D', $name)
                || $this->hasAttribute($name)
                || $this->canGetProperty($name)
                || $this->canSetProperty($name)) {
                throw new InvalidConfigException('Invalid or duplicate field name.');
            }

            $default = $type === 'checkbox_list'
                ? []
                : ($type === 'checkbox' ? '0' : null);

            $this->defineAttribute($name, $default);
            $this->_fieldLabels[$name] = $field['label'] ?? $name;

            if ($type === 'checkbox_list') {
                // Yii renders an empty hidden input when no boxes are checked.
                $this->addRule($name, 'filter', [
                    'filter' => static function ($value) {
                        return $value === '' || $value === null ? [] : $value;
                    },
                    'skipOnEmpty' => false,
                ]);
            } else {
                // Reject arrays/objects sent in place of a single input value.
                $this->addRule($name, 'validateScalar', ['skipOnEmpty' => false]);
            }

            if ($required) {
                $options = $type === 'checkbox' ? ['requiredValue' => '1', 'strict' => true] : [];
                $this->addRule($name, 'required', $options);
            }

            switch ($type) {
                case 'text':
                case 'textarea':
                case 'email':
                case 'phone':
                    $this->addRule($name, 'string', [
                        'max' => (int)($field['max_length'] ?? ($type === 'textarea' ? 5000 : 255)),
                    ]);
                    if ($type === 'email') {
                        $this->addRule($name, 'email');
                    } elseif ($type === 'phone') {
                        $this->addRule($name, 'match', ['pattern' => '/^\+?[0-9][0-9 ()-]{4,29}$/D']);
                    }
                    break;

                case 'number':
                    $options = [];
                    if (isset($field['min'])) {
                        $options['min'] = $field['min'];
                    }
                    if (isset($field['max'])) {
                        $options['max'] = $field['max'];
                    }
                    $this->addRule($name, 'number', $options);
                    break;

                case 'date':
                    $this->addRule($name, 'date', ['format' => 'php:Y-m-d']);
                    break;

                case 'select':
                case 'radio':
                case 'checkbox_list':
                    if (empty($field['options']) || !is_array($field['options'])) {
                        throw new InvalidConfigException('Choice field requires options.');
                    }
                    $rule = [
                        'range' => array_map('strval', array_keys($field['options'])),
                        'strict' => true,
                    ];
                    if ($type === 'checkbox_list') {
                        $this->addRule($name, 'each', [
                            'rule' => array_merge(['in'], $rule),
                        ]);
                    } else {
                        $this->addRule($name, 'in', $rule);
                    }
                    break;

                case 'checkbox':
                    $this->addRule($name, 'boolean', [
                        'trueValue' => '1',
                        'falseValue' => '0',
                        'strict' => true,
                        'skipOnEmpty' => false,
                    ]);
                    break;

                default:
                    throw new InvalidConfigException('Unsupported field type.');
            }
        }
    }


    public function rules()
    {
        return [

            ['consent_to_the_processing_of_my_personal_data', 'required',
                'on' => self::SCENARIO_REGISTER
            ],
            ['consent_to_the_processing_of_my_personal_data', 'compare', 'compareValue' => 1, 'operator' => '==',
                'message' => I18n::translate('you_must_accept_the_terms')],
        ];
    }



    public function attributeLabels()
    {
        return $this->_fieldLabels;
    }

    public function validateScalar($attribute)
    {
        $value = $this->$attribute;
        if ($value !== null && !is_scalar($value)) {
            $this->addError($attribute, 'Invalid input value.');
        }
    }
}
