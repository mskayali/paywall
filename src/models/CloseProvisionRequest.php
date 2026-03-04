<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Close Provision Request Model
 * 
 * @property string $MerchantUniqueCode
 * @property string $Date
 * @property float|null $ProvisionAmount
 */
class CloseProvisionRequest extends Model
{
    public $MerchantUniqueCode;
    public $Date;
    public $ProvisionAmount;

    public function rules()
    {
        return [
            [['MerchantUniqueCode', 'Date'], 'required'],
            [['MerchantUniqueCode'], 'string', 'max' => 250],
            [['Date'], 'date', 'format' => 'Y-m-d'],
            [['ProvisionAmount'], 'number', 'min' => 0],
        ];
    }

    public function attributeLabels()
    {
        return [
            'MerchantUniqueCode' => 'Merchant Unique Code',
            'Date' => 'Payment Date',
            'ProvisionAmount' => 'Provision Amount',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
            'Date' => (string)$this->Date,
            'ProvisionAmount' => $this->ProvisionAmount !== null ? (float)$this->ProvisionAmount : null,
        ], fn($v) => $v !== null);
    }
}