<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class RejectPaymentRequest
 *
 * @property integer $PaymentId
 */
class RejectPaymentRequest extends Model
{
    public $PaymentId;

    public function rules()
    {
        return [
            [['PaymentId'], 'required'],
            [['PaymentId'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment Id',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
        ], function ($value) {
            return $value !== null;
        });
    }
}
