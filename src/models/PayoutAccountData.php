<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutAccountData extends Model
{
    public $Result;
    public $PayoutTransactionId;
    public $MerchantUniqueCode;
    public $UniqueCode;
    public $Amount;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [['PayoutTransactionId'], 'integer'],
            [['MerchantUniqueCode', 'UniqueCode'], 'string'],
            [['Amount'], 'number'],
        ];
    }
}
