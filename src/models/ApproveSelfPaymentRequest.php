<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfPaymentRequest
 *
 * @property integer $PaymentId
 * @property boolean|null $SameReflectionDateWithMember
 * @property Payout|null $Payout
 */
class ApproveSelfPaymentRequest extends Model
{
    public int $PaymentId;
    public ?bool $SameReflectionDateWithMember = null;
    public ?Payout $Payout = null;

    public function rules(): array
    {
        return [
            [['PaymentId'], 'required'],
            [['PaymentId'], 'integer'],
            [['SameReflectionDateWithMember'], 'boolean'],
            [['Payout'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'PaymentId' => 'Payment ID on Paywall side',
            'SameReflectionDateWithMember' => 'Same value date with member',
            'Payout' => 'Earning distribution information',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
            'SameReflectionDateWithMember' => $this->SameReflectionDateWithMember,
            'Payout' => $this->Payout?->toApiArray(),
        ], static fn($value) => $value !== null);
    }
}
