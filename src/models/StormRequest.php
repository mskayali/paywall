<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormRequest extends Model
{
    public $PaymentDetail;
    public $CardMethod;
    public $CardModel;
    public $Payments = [];

    public function rules()
    {
        return [
            [['PaymentDetail', 'CardMethod', 'CardModel', 'Payments'], 'required'],
            [['CardMethod', 'CardModel'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'PaymentDetail' => $this->PaymentDetail ? $this->PaymentDetail->toApiArray() : null,
            'CardMethod' => $this->CardMethod,
            'CardModel' => $this->CardModel,
            'Payments' => array_map(fn($payment) => $payment->toApiArray(), $this->Payments),
        ];
    }
}
