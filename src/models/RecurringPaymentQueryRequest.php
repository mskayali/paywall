<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringPaymentQueryRequest extends Model
{
    public $subscriptionid;
    public $paymentid;

    public function rules()
    {
        return [
            [['subscriptionid', 'paymentid'], 'required'],
            [['subscriptionid', 'paymentid'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'subscriptionid' => $this->subscriptionid,
            'paymentid'      => $this->paymentid,
        ];
    }
}
