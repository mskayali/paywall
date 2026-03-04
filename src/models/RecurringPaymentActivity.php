<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringPaymentActivity extends Model
{
    public $PaymentActivityId;
    public $PaymentStatusId;
    public $PaymentStatus;
    public $PaymentActivityTypeId;
    public $PaymentActivityType;

    public function rules()
    {
        return [
            [['PaymentActivityId', 'PaymentStatusId', 'PaymentActivityTypeId'], 'integer'],
            [['PaymentStatus', 'PaymentActivityType'], 'string'],
        ];
    }
}
