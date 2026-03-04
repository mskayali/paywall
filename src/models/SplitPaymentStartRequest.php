<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class SplitPaymentStartRequest extends Model
{
    public $PaymentDetail;
    public $CardModel;
    public $Payments;

    public function rules()
    {
        return [
            [['PaymentDetail', 'CardModel', 'Payments'], 'required'],
            [['PaymentDetail'], 'safe'],
            [['CardModel'], 'integer'],
            [['Payments'], 'safe'],
        ];
    }

    public function toApi(): array
    {
        return [
            'PaymentDetail' => $this->PaymentDetail,
            'CardModel' => $this->CardModel,
            'Payments' => $this->Payments,
        ];
    }
}
