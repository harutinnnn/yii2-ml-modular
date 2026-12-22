<?php

namespace common\models;

use yii\helpers\Json;

/**
 * Validates the admin builder's JSON before it is saved.
 * Compatible with EventRegistrationDynamicModel's option map format.
 */
final class EventFormSchema
{
    private const TYPES = [
        'text', 'textarea', 'email', 'phone', 'number', 'date',
//        'select', 'radio', 'checkbox', 'checkbox_list',
    ];


    public static $defaultForm = [

        [
            "name" => "name",
            "label" => "name",
            "type" => "text",
            "placeholder" => "name",
            "required" => true,
            "max_length" => 150
        ],
        [
            "name" => "surname",
            "label" => "surname",
            "type" => "text",
            "placeholder" => "surname",
            "required" => true,
            "max_length" => 150
        ],
        [
            "name" => "email",
            "label" => "email",
            "type" => "email",
            "placeholder" => "email",
            "required" => true,
            "max_length" => 150
        ],
        [
            "name" => "phone",
            "label" => "phone",
            "type" => "phone",
            "placeholder" => "",
            "required" => true,
            "max_length" => 150
        ],

    ];

    public static function fromJson($json): array
    {
        if (!is_string($json) || strlen($json) > 60000) {
            throw new \InvalidArgumentException('Missing or oversized form configuration.');
        }

        $raw = Json::decode($json);
        if (!is_array($raw) || array_values($raw) !== $raw || count($raw) > 50) {
            throw new \InvalidArgumentException('The form must contain at most 50 fields.');
        }

        $fields = [];
        $names = [];

        foreach ($raw as $index => $field) {
            $prefix = 'Field ' . ($index + 1) . ': ';
            if (!is_array($field)) {
                throw new \InvalidArgumentException($prefix . 'invalid field.');
            }

            $name = $field['name'] ?? null;
            $type = $field['type'] ?? null;
            $required = $field['required'] ?? false;

            if (!is_string($name) || !preg_match('/^[a-z][a-z0-9_]{0,49}$/D', $name)
                || isset($names[$name])) {
                throw new \InvalidArgumentException($prefix . 'invalid or duplicate field name.');
            }

            if (!in_array($type, self::TYPES, true) || !is_bool($required)) {
                throw new \InvalidArgumentException($prefix . 'invalid type or required setting.');
            }

            $item = [
                'name' => $name,
                'label' => self::text($field['label'] ?? null, true, $prefix . 'label'),
                'type' => $type,
                'placeholder' => self::text($field['placeholder'] ?? '', false, $prefix . 'placeholder'),
                'required' => $required,
            ];

            if (in_array($type, ['select', 'radio', 'checkbox_list'], true)) {
                $options = $field['options'] ?? null;
                if (!is_array($options) || count($options) < 1 || count($options) > 50) {
                    throw new \InvalidArgumentException($prefix . 'provide 1–50 options.');
                }
                $item['options'] = [];
                foreach ($options as $value => $label) {
                    if (!is_string($value) || !preg_match('/^[a-zA-Z_][a-zA-Z0-9_-]{0,79}$/D', $value)) {
                        throw new \InvalidArgumentException($prefix . 'invalid option key.');
                    }
                    $item['options'][$value] = self::text($label, true, $prefix . 'option label');
                }
            }

            if (in_array($type, ['text', 'textarea', 'email', 'phone'], true)
                && array_key_exists('max_length', $field)) {
                $length = $field['max_length'];
                if (!is_int($length) || $length < 1 || $length > 5000) {
                    throw new \InvalidArgumentException($prefix . 'maximum length must be 1–5000.');
                }
                $item['max_length'] = $length;
            }

            if ($type === 'number') {
                foreach (['min', 'max'] as $key) {
                    if (array_key_exists($key, $field)) {
                        $value = $field[$key];
                        if ((!is_int($value) && !is_float($value)) || !is_finite((float)$value)) {
                            throw new \InvalidArgumentException($prefix . 'invalid number limit.');
                        }
                        $item[$key] = $value;
                    }
                }
                if (isset($item['min'], $item['max']) && $item['min'] > $item['max']) {
                    throw new \InvalidArgumentException($prefix . 'minimum exceeds maximum.');
                }
            }

            $names[$name] = true;
            $fields[] = $item;
        }

        // The model additionally rejects attribute names that collide with Yii properties.
        new EventRegistrationDynamicModel($fields);

        if (strlen(Json::encode($fields)) > 60000) {
            throw new \InvalidArgumentException('Form configuration exceeds 60 KB.');
        }

        return $fields;
    }

    private static function text($value, bool $required, string $label): string
    {
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8') || strpos($value, "\0") !== false) {
            throw new \InvalidArgumentException($label . ' must be valid text.');
        }

        $value = trim($value);
        if (($required && $value === '') || mb_strlen($value, 'UTF-8') > 200
            || preg_match('/[\r\n]/', $value)) {
            throw new \InvalidArgumentException($label . ' must contain up to 200 characters on one line.');
        }

        return $value;
    }
}
