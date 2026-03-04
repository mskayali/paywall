<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Refund Request Model
 * 
 * @property string $Date
 * @property string $MerchantUniqueCode
 * @property bool $CompletePartialRefund
 * @property array $MarketPlace
 */
class RefundRequest extends Model
{
    public $Date;
    public $MerchantUniqueCode;
    public $CompletePartialRefund;
    public $MarketPlace;

    public function rules()
    {
        return [
            [['Date', 'MerchantUniqueCode'], 'required'],
            [['Date'], 'date', 'format' => 'Y-m-d'],
            [['MerchantUniqueCode'], 'string', 'max' => 250],
            [['CompletePartialRefund'], 'boolean'],
            [['MarketPlace'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Date' => 'Payment Date',
            'MerchantUniqueCode' => 'Merchant Unique Code',
            'CompletePartialRefund' => 'Complete Partial Refund',
            'MarketPlace' => 'MarketPlace Settings',
        ];
    }

    /**
     * Set marketplace delete existing records option
     * @param bool $deleteExistingRecords
     */
    public function setMarketPlaceDeleteExistingRecords(bool $deleteExistingRecords)
    {
        $this->MarketPlace = [
            'DeleteExistingRecords' => $deleteExistingRecords
        ];
    }

    public function toApiArray()
    {
        $data = [
            'Date' => (string)$this->Date,
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
        ];

        if ($this->CompletePartialRefund !== null) {
            $data['CompletePartialRefund'] = (bool)$this->CompletePartialRefund;
        }

        if (!empty($this->MarketPlace)) {
            $data['MarketPlace'] = $this->MarketPlace;
        }

        return $data;
    }
}