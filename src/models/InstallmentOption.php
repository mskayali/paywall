<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Installment Option Model
 * 
 * @property int $PaymentGatewayId
 * @property string $PaymentGatewayName
 * @property int $Installment
 * @property float $Commission
 * @property float $Interest
 * @property float $RawAmount
 * @property float $InterestAmount
 */
class InstallmentOption extends Model
{
    public $PaymentGatewayId;
    public $PaymentGatewayName;
    public $Installment;
    public $Commission;
    public $Interest;
    public $RawAmount;
    public $InterestAmount;

    public function rules()
    {
        return [
            [['PaymentGatewayId', 'Installment'], 'integer'],
            [['PaymentGatewayName'], 'string'],
            [['Commission', 'Interest', 'RawAmount', 'InterestAmount'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentGatewayId' => 'Payment Gateway ID',
            'PaymentGatewayName' => 'Payment Gateway Name',
            'Installment' => 'Installment Count',
            'Commission' => 'Commission',
            'Interest' => 'Interest Rate',
            'RawAmount' => 'Raw Amount',
            'InterestAmount' => 'Interest Amount',
        ];
    }
}