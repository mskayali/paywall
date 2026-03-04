<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutIbanRequest extends Model
{
    public $PayoutProviderKey;
    public $MerchantGroupCode;
    public $MerchantUniqueCode;
    public $ReceiverTitle;
    public $ReceiverIban;
    public $ReceiverIdentity;
    public $Description;
    public $Amount;
    public $CurrencyId;
    public $CallbackSupport;
    public $CallbackAddress;

    public function rules()
    {
        return [
            [['PayoutProviderKey', 'MerchantUniqueCode', 'ReceiverTitle', 'ReceiverIban', 'Description', 'Amount', 'CurrencyId'], 'required'],
            [['Amount'], 'number'],
            [['CurrencyId'], 'integer'],
            [['CallbackSupport'], 'boolean'],
            [['PayoutProviderKey', 'MerchantGroupCode', 'MerchantUniqueCode', 'ReceiverTitle', 'ReceiverIban', 'ReceiverIdentity', 'Description', 'CallbackAddress'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'PayoutProviderKey'   => $this->PayoutProviderKey,
            'MerchantGroupCode'   => $this->MerchantGroupCode,
            'MerchantUniqueCode'  => $this->MerchantUniqueCode,
            'ReceiverTitle'       => $this->ReceiverTitle,
            'ReceiverIban'        => $this->ReceiverIban,
            'ReceiverIdentity'    => $this->ReceiverIdentity,
            'Description'         => $this->Description,
            'Amount'              => $this->Amount,
            'CurrencyId'          => $this->CurrencyId,
            'CallbackSupport'     => $this->CallbackSupport,
            'CallbackAddress'     => $this->CallbackAddress,
        ];
    }
}
