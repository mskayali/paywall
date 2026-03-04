<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkPaymentCallbackRetryRequest extends Model
{
    public $Date;
    public $MerchantUniqueCode;

    public function rules()
    {
        return [
            [['Date', 'MerchantUniqueCode'], 'required'],
            [['Date'], 'safe'],
            [['MerchantUniqueCode'], 'string'],
        ];
    }

    public function toApi(): array
    {
        return [
            'Date' => $this->Date,
            'MerchantUniqueCode' => $this->MerchantUniqueCode,
        ];
    }
}
