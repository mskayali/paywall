<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Empty response body (returns null on success)
 */
class ProductMemberEarningIncreaseBody extends Model
{
    public function rules()
    {
        return [];
    }

    public function toApiArray(): array
    {
        return [];
    }
}
