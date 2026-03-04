<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $PaymentId
 * @property integer[] $ProductIds
 * @property Payout|null $Payout
 * @property boolean|null $SameReflectionDateWithMember
 */
class ApproveProductRequest extends Model
{
    public $PaymentId;
    public $ProductIds = [];
    public $Payout;
    public $SameReflectionDateWithMember;

    public function rules()
    {
        return [
            [['PaymentId', 'ProductIds'], 'required'],
            [['PaymentId'], 'integer'],
            [['ProductIds'], 'each', 'rule' => ['integer']],
            [['SameReflectionDateWithMember'], 'boolean'],
            [['Payout'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Paywall Payment Id',
            'ProductIds' => 'Product Ids',
            'Payout' => 'Payout Information',
            'SameReflectionDateWithMember' => 'Same Reflection Date With Member',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PaymentId' => (int) $this->PaymentId,
            'ProductIds' => array_map('intval', $this->ProductIds),
            'SameReflectionDateWithMember' => $this->SameReflectionDateWithMember !== null ? (bool) $this->SameReflectionDateWithMember : null,
            'Payout' => $this->Payout instanceof Payout ? $this->Payout->toApiArray() : null,
        ], function ($value) {
            return $value !== null;
        });
    }
}
