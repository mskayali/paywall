<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Cancel Payment Request Model
 * 
 * @property string $Date
 * @property string $MerchantUniqueCode
 * @property array $MarketPlace
 */
class CancelPaymentRequest extends Model
{
    public $Date;
    public $MerchantUniqueCode;
    public $MarketPlace;

    public function rules()
    {
        return [
            [['Date', 'MerchantUniqueCode'], 'required'],
            [['Date'], 'date', 'format' => 'Y-m-d'],
            [['MerchantUniqueCode'], 'string', 'max' => 250],
            [['MarketPlace'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Date' => 'Transaction Date',
            'MerchantUniqueCode' => 'Merchant Unique Code',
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

        if (!empty($this->MarketPlace)) {
            $data['MarketPlace'] = $this->MarketPlace;
        }

        return $data;
    }
}