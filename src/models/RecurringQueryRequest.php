<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringQueryRequest extends Model
{
    public $subscriptionmerchantcode;

    public function rules()
    {
        return [
            [['subscriptionmerchantcode'], 'required'],
            [['subscriptionmerchantcode'], 'string'],
        ];
    }

    public function toQuery(): array
    {
        return [
            'subscriptionmerchantcode' => $this->subscriptionmerchantcode,
        ];
    }
}
