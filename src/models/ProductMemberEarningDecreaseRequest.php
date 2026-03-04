<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $PaymentId
 * @property integer $ProductId
 * @property float $Earning
 */
class ProductMemberEarningDecreaseRequest extends Model
{
    public $PaymentId;
    public $ProductId;
    public $Earning;

    public function rules()
    {
        return [
            [['PaymentId', 'ProductId', 'Earning'], 'required'],
            [['PaymentId', 'ProductId'], 'integer'],
            [['Earning'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment Id',
            'ProductId' => 'Product Id',
            'Earning' => 'Earning Amount (Decrease)',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
            'ProductId' => (int)$this->ProductId,
            'Earning' => (float)$this->Earning,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
