<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfProductRequest
 *
 * @property integer $PaymentId
 * @property integer[] $ProductIds
 * @property PayoutModel|null $Payout
 * @property boolean|null $SameReflectionDateWithMember
 */
class ApproveSelfProductRequest extends Model
{
    public int $PaymentId;
    public array $ProductIds = [];
    public ?PayoutModel $Payout = null;
    public ?bool $SameReflectionDateWithMember = null;

    public function rules(): array
    {
        return [
            [['PaymentId', 'ProductIds'], 'required'],
            [['PaymentId'], 'integer'],
            [['ProductIds'], 'each', 'rule' => ['integer']],
            [['SameReflectionDateWithMember'], 'boolean'],
            [['Payout'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'PaymentId' => 'Payment Id',
            'ProductIds' => 'Product Ids',
            'Payout' => 'Payout',
            'SameReflectionDateWithMember' => 'Same Reflection Date With Member',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
            'ProductIds' => array_map('intval', $this->ProductIds),
            'Payout' => $this->Payout?->toApiArray(),
            'SameReflectionDateWithMember' => $this->SameReflectionDateWithMember,
        ], static fn($v) => $v !== null);
    }
}
