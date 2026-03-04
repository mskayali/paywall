<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Response Body model for UpdateEarningReflectionDateById
 * This API returns null body when success.
 */
class UpdateEarningReflectionDateByIdBody extends Model
{
    public function rules()
    {
        return [];
    }

    public function attributeLabels()
    {
        return [];
    }

    public function toApiArray(): array
    {
        return [];
    }
}
