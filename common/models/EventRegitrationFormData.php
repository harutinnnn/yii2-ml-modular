<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "event_regitration_form_data".
 *
 * @property int $id
 * @property int $registration_id
 * @property string $name
 * @property string $value
 *
 * @property EventRegistrations $registration
 */
class EventRegitrationFormData extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'event_regitration_form_data';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['registration_id', 'name', 'value'], 'required'],
            [['registration_id'], 'integer'],
            [['value'], 'string'],
            [['name'], 'string', 'max' => 100],
            [['registration_id'], 'exist', 'skipOnError' => true, 'targetClass' => EventRegistrations::class, 'targetAttribute' => ['registration_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'registration_id' => 'Registration ID',
            'name' => 'Name',
            'value' => 'Value',
        ];
    }

    /**
     * Gets query for [[Registration]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRegistration()
    {
        return $this->hasOne(EventRegistrations::class, ['id' => 'registration_id']);
    }

}
