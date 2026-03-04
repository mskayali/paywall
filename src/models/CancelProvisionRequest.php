<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Cancel Provision Request Model
 * 
 * @property string $MerchantUniqueCode
 * @property string $Date
 */
class CancelProvisionRequest extends Model
{
    public $MerchantUniqueCode;
    public $Date;

    public function rules()
    {
        return [
            [['MerchantUniqueCode', 'Date'], 'required'],
            [['MerchantUniqueCode'], 'string', 'max' => 250],
            [['Date'], 'date', 'format' => 'Y-m-d'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'MerchantUniqueCode' => 'Merchant Unique Code',
            'Date' => 'Payment Date',
        ];
    }

    public function toApiArray()
    {
        return [
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
            'Date' => (string)$this->Date,
        ];
    }
}