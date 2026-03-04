<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormPaymentDetail extends Model
{
    public $Amount;
    public $MerchantUniqueCode;
    public $CurrencyId;
    public $Installment;
    public $CallbackAddress;
    public $ChannelId;
    public $TagId;
    public $ClientIP;
    public $Half2D;
    public $CallbackBodySplit;
    public $CallbackBodyCompression;

    public function rules()
    {
        return [
            [['Amount', 'MerchantUniqueCode', 'CurrencyId', 'Installment', 'CallbackAddress', 'ClientIP'], 'required'],
            [['Amount'], 'number'],
            [['CurrencyId', 'Installment', 'ChannelId', 'TagId'], 'integer'],
            [['MerchantUniqueCode', 'CallbackAddress', 'ClientIP'], 'string'],
            [['Half2D', 'CallbackBodySplit', 'CallbackBodyCompression'], 'boolean'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Amount' => $this->Amount,
            'MerchantUniqueCode' => $this->MerchantUniqueCode,
            'CurrencyId' => $this->CurrencyId,
            'Installment' => $this->Installment,
            'CallbackAddress' => $this->CallbackAddress,
            'ChannelId' => $this->ChannelId,
            'TagId' => $this->TagId,
            'ClientIP' => $this->ClientIP,
            'Half2D' => $this->Half2D,
            'CallbackBodySplit' => $this->CallbackBodySplit,
            'CallbackBodyCompression' => $this->CallbackBodyCompression,
        ];
    }
}
