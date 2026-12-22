<?php

namespace common\components;

class DynamicFormDataHelper
{

    public static function getApplicantName($formData)
    {

        $name = null;


        foreach ($formData as $formDataModel) {

            if (isset($formDataModel->name) && $formDataModel->name == 'name') {
                $name = $formDataModel->value;
            }

            if (isset($formDataModel->name) && $formDataModel->name == 'surname') {

                $name .= ' ' . $formDataModel->value;
            }

            if (isset($formDataModel->name) && $formDataModel->name == 'first_name') {
                $name = $formDataModel->value;
            }

            if (isset($formDataModel->name) && $formDataModel->name == 'last_name') {

                $name .= ' ' . $formDataModel->value;
            }

            if (isset($formDataModel->name) && $formDataModel->name == 'name') {
                $name = $formDataModel->value;
            }
        }


        return $name;

    }

    public static function getApplicantData($formData, $fieldName)
    {

        foreach ($formData as $formDataModel) {
            if (isset($formDataModel->name) && $formDataModel->name == $fieldName) {
                return $formDataModel->value;
            }
        }


        return null;

    }

}