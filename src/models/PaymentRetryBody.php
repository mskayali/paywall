<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Empty Body – Service returns null
 */
class PaymentRetryBody extends Model
{
    public function toApiArray(): array
    {
        return [];
    }
}
