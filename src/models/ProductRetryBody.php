<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Empty Body Response for Product Retry
 */
class ProductRetryBody extends Model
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
