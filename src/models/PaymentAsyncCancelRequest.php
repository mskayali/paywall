<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentAsyncCancelRequest model for Paywall API
 *
 * @property string $PaymentRequestId
 */
class PaymentAsyncCancelRequest extends Model
{
    public $PaymentRequestId;

    public function rules()
    {
        return [
            [['PaymentRequestId'], 'required'],
            [['PaymentRequestId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentRequestId' => 'Payment Request ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'PaymentRequestId' => (string)$this->PaymentRequestId,
        ];
    }
}
