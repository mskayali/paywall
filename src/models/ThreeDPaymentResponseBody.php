<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * 3D Payment Response Body Model
 * 
 * @property string|null $Message
 * @property string $RedirectUrl
 * @property PaymentInfo $Payment
 */
class ThreeDPaymentResponseBody extends Model
{
    public $Message;
    public $RedirectUrl;
    public $Payment;

    public function rules()
    {
        return [
            [['RedirectUrl'], 'required'],
            [['Message', 'RedirectUrl'], 'string'],
            [['Payment'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Message' => 'Message',
            'RedirectUrl' => 'Redirect URL',
            'Payment' => 'Payment Information',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Message' => $this->Message,
            'RedirectUrl' => $this->RedirectUrl,
            'Payment' => $this->Payment ? $this->Payment->toApiArray() : null,
        ], fn($v) => $v !== null);
    }
}