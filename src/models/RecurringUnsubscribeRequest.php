<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringUnsubscribeRequest extends Model
{
    public $SubscriptionMerchantCode;

    public function rules()
    {
        return [
            [['SubscriptionMerchantCode'], 'required'],
            [['SubscriptionMerchantCode'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'SubscriptionMerchantCode' => $this->SubscriptionMerchantCode,
        ];
    }
}
