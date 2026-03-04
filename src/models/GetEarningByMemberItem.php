<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property boolean $IsSubMerchant
 * @property integer $PaymentId
 * @property integer $ProductId
 * @property integer $CurrencyId
 * @property string $Currency
 * @property integer $CalculationCommissionType
 * @property float $CalculationCommission
 * @property float $Earning
 * @property integer $MarketPlaceEarningStatusId
 * @property string $MarketPlaceEarningStatus
 * @property integer $MarketPlaceEarningTransactionId
 * @property string $ReflectionDate
 * @property string $CalculationDateTime
 */
class GetEarningByMemberItem extends Model
{
    public $Id;
    public $IsSubMerchant;
    public $PaymentId;
    public $ProductId;
    public $CurrencyId;
    public $Currency;
    public $CalculationCommissionType;
    public $CalculationCommission;
    public $Earning;
    public $MarketPlaceEarningStatusId;
    public $MarketPlaceEarningStatus;
    public $MarketPlaceEarningTransactionId;
    public $ReflectionDate;
    public $CalculationDateTime;

    public function rules()
    {
        return [
            [['Id', 'PaymentId', 'ProductId', 'CurrencyId', 'CalculationCommissionType', 'MarketPlaceEarningStatusId', 'MarketPlaceEarningTransactionId'], 'integer'],
            [['IsSubMerchant'], 'boolean'],
            [['Currency', 'MarketPlaceEarningStatus'], 'string'],
            [['CalculationCommission', 'Earning'], 'number'],
            [['ReflectionDate', 'CalculationDateTime'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Id',
            'IsSubMerchant' => 'Is Sub Merchant',
            'PaymentId' => 'Payment Id',
            'ProductId' => 'Product Id',
            'CurrencyId' => 'Currency Id',
            'Currency' => 'Currency',
            'CalculationCommissionType' => 'Calculation Commission Type',
            'CalculationCommission' => 'Calculation Commission',
            'Earning' => 'Earning',
            'MarketPlaceEarningStatusId' => 'Market Place Earning Status Id',
            'MarketPlaceEarningStatus' => 'Market Place Earning Status',
            'MarketPlaceEarningTransactionId' => 'Market Place Earning Transaction Id',
            'ReflectionDate' => 'Reflection Date',
            'CalculationDateTime' => 'Calculation DateTime',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Id' => (int)$this->Id,
            'IsSubMerchant' => (bool)$this->IsSubMerchant,
            'PaymentId' => (int)$this->PaymentId,
            'ProductId' => (int)$this->ProductId,
            'CurrencyId' => (int)$this->CurrencyId,
            'Currency' => (string)$this->Currency,
            'CalculationCommissionType' => (int)$this->CalculationCommissionType,
            'CalculationCommission' => (float)$this->CalculationCommission,
            'Earning' => (float)$this->Earning,
            'MarketPlaceEarningStatusId' => (int)$this->MarketPlaceEarningStatusId,
            'MarketPlaceEarningStatus' => (string)$this->MarketPlaceEarningStatus,
            'MarketPlaceEarningTransactionId' => (int)$this->MarketPlaceEarningTransactionId,
            'ReflectionDate' => $this->ReflectionDate,
            'CalculationDateTime' => $this->CalculationDateTime,
        ];
    }
}
