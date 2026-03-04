<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentAsyncCancelBody model for Paywall API
 *
 * @property string $PaymentRequestId
 * @property string $PaymentRequestActivityId
 * @property int $PaymentRequestActivityTypeId
 * @property int $PaymentStatus
 */
class PaymentAsyncCancelBody extends Model
{
    public $PaymentRequestId;
    public $PaymentRequestActivityId;
    public $PaymentRequestActivityTypeId;
    public $PaymentStatus;

    public function rules()
    {
        return [
            [['PaymentRequestId', 'PaymentRequestActivityId'], 'string'],
            [['PaymentRequestActivityTypeId', 'PaymentStatus'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentRequestId' => 'Payment Request ID',
            'PaymentRequestActivityId' => 'Payment Request Activity ID',
            'PaymentRequestActivityTypeId' => 'Payment Request Activity Type ID',
            'PaymentStatus' => 'Payment Status',
        ];
    }

    public function toApiArray()
    {
        return [
            'PaymentRequestId' => (string)$this->PaymentRequestId,
            'PaymentRequestActivityId' => (string)$this->PaymentRequestActivityId,
            'PaymentRequestActivityTypeId' => (int)$this->PaymentRequestActivityTypeId,
            'PaymentStatus' => (int)$this->PaymentStatus,
        ];
    }
}
