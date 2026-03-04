<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $PaymentId
 * @property integer $ProductId
 * @property string $ProductExternalId
 * @property string $ProductName
 * @property float $ProductAmount
 * @property integer $MerchantEarningId
 * @property float $MerchantEarning
 * @property string $MerchantReflectionDate
 * @property integer $SubMerchantEarningId
 * @property float $SubMerchantEarning
 * @property string $SubMerchantReflectionDate
 * @property integer $MerchantEarningStatusId
 * @property integer $MerchantPayoutTransactionId
 * @property integer $SubMerchantEarningStatusId
 * @property integer $SubMerchantPayoutTransactionId
 */
class ProductEarningReportBody extends Model
{
    public $PaymentId;
    public $ProductId;
    public $ProductExternalId;
    public $ProductName;
    public $ProductAmount;
    public $MerchantEarningId;
    public $MerchantEarning;
    public $MerchantReflectionDate;
    public $SubMerchantEarningId;
    public $SubMerchantEarning;
    public $SubMerchantReflectionDate;
    public $MerchantEarningStatusId;
    public $MerchantPayoutTransactionId;
    public $SubMerchantEarningStatusId;
    public $SubMerchantPayoutTransactionId;

    public function rules()
    {
        return [
            [['PaymentId', 'ProductId', 'MerchantEarningId', 'SubMerchantEarningId', 'MerchantEarningStatusId', 'MerchantPayoutTransactionId', 'SubMerchantEarningStatusId', 'SubMerchantPayoutTransactionId'], 'integer'],
            [['ProductAmount', 'MerchantEarning', 'SubMerchantEarning'], 'number'],
            [['ProductExternalId', 'ProductName'], 'string'],
            [['MerchantReflectionDate', 'SubMerchantReflectionDate'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment Id',
            'ProductId' => 'Product Id',
            'ProductExternalId' => 'Product External Id',
            'ProductName' => 'Product Name',
            'ProductAmount' => 'Product Amount',
            'MerchantEarningId' => 'Merchant Earning Id',
            'MerchantEarning' => 'Merchant Earning',
            'MerchantReflectionDate' => 'Merchant Reflection Date',
            'SubMerchantEarningId' => 'Sub Merchant Earning Id',
            'SubMerchantEarning' => 'Sub Merchant Earning',
            'SubMerchantReflectionDate' => 'Sub Merchant Reflection Date',
            'MerchantEarningStatusId' => 'Merchant Earning Status Id',
            'MerchantPayoutTransactionId' => 'Merchant Payout Transaction Id',
            'SubMerchantEarningStatusId' => 'Sub Merchant Earning Status Id',
            'SubMerchantPayoutTransactionId' => 'Sub Merchant Payout Transaction Id',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'PaymentId' => $this->PaymentId,
            'ProductId' => $this->ProductId,
            'ProductExternalId' => $this->ProductExternalId,
            'ProductName' => $this->ProductName,
            'ProductAmount' => $this->ProductAmount,
            'MerchantEarningId' => $this->MerchantEarningId,
            'MerchantEarning' => $this->MerchantEarning,
            'MerchantReflectionDate' => $this->MerchantReflectionDate,
            'SubMerchantEarningId' => $this->SubMerchantEarningId,
            'SubMerchantEarning' => $this->SubMerchantEarning,
            'SubMerchantReflectionDate' => $this->SubMerchantReflectionDate,
            'MerchantEarningStatusId' => $this->MerchantEarningStatusId,
            'MerchantPayoutTransactionId' => $this->MerchantPayoutTransactionId,
            'SubMerchantEarningStatusId' => $this->SubMerchantEarningStatusId,
            'SubMerchantPayoutTransactionId' => $this->SubMerchantPayoutTransactionId,
        ];
    }
}
