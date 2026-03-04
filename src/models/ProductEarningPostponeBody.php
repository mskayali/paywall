<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Empty Body Response for Product Earning Postpone
 */
class ProductEarningPostponeBody extends Model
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
