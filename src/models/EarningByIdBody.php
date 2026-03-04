<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property integer $PaymentId
 * @property integer $ProductId
 * @property integer $MerchantId
 * @property integer $MemberId
 * @property boolean $IsSubMerchant
 * @property float $Earning
 * @property string $ReflectionDate
 * @property integer $EarningStatusId
 */
class EarningByIdBody extends Model
{
    public $Id;
    public $PaymentId;
    public $ProductId;
    public $MerchantId;
    public $MemberId;
    public $IsSubMerchant;
    public $Earning;
    public $ReflectionDate;
    public $EarningStatusId;

    public function rules()
    {
        return [
            [['Id', 'PaymentId', 'ProductId', 'MerchantId', 'MemberId', 'EarningStatusId'], 'integer'],
            [['IsSubMerchant'], 'boolean'],
            [['Earning'], 'number'],
            [['ReflectionDate'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Earning Id',
            'PaymentId' => 'Payment Id',
            'ProductId' => 'Product Id',
            'MerchantId' => 'Merchant Id',
            'MemberId' => 'Member Id',
            'IsSubMerchant' => 'Is Sub Merchant',
            'Earning' => 'Earning',
            'ReflectionDate' => 'Reflection Date',
            'EarningStatusId' => 'Earning Status Id',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Id' => (int)$this->Id,
            'PaymentId' => (int)$this->PaymentId,
            'ProductId' => (int)$this->ProductId,
            'MerchantId' => (int)$this->MerchantId,
            'MemberId' => (int)$this->MemberId,
            'IsSubMerchant' => (bool)$this->IsSubMerchant,
            'Earning' => (float)$this->Earning,
            'ReflectionDate' => $this->ReflectionDate,
            'EarningStatusId' => (int)$this->EarningStatusId,
        ];
    }
}
