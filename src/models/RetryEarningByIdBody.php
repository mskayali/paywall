<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Response Body model for RetryEarningById
 * This API returns null body when success.
 */
class RetryEarningByIdBody extends Model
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
