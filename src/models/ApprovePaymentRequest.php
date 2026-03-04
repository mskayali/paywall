<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApprovePaymentRequest
 *
 * Request model for "Payment-Based Payment Approval".
 *
 * @property int $PaymentId
 * @property bool|null $SameReflectionDateWithMember
 * @property ApprovePaymentPayout|null $Payout
 */
class ApprovePaymentRequest extends Model
{
    /** @var int */
    public $PaymentId;

    /** @var bool|null */
    public $SameReflectionDateWithMember;

    /** @var ApprovePaymentPayout|null */
    public $Payout;

    public function rules()
    {
        return [
            [['PaymentId'], 'required'],
            [['PaymentId'], 'integer'],
            [['SameReflectionDateWithMember'], 'boolean'],
            [['Payout'], 'safe'], // Nested model handled separately
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment ID',
            'SameReflectionDateWithMember' => 'Same Reflection Date With Member',
            'Payout' => 'Payout Details',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
            'SameReflectionDateWithMember' => $this->SameReflectionDateWithMember,
            'Payout' => $this->Payout ? $this->Payout->toApiArray() : null,
        ], static function ($v) {
            return $v !== null;
        });
    }
}
