<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutAccountRequest extends Model
{
    public $PayoutProviderKey;
    public $MerchantGroupCode;
    public $MerchantUniqueCode;
    public $ReceiverTitle;
    public $ReceiverAccount;
    public $ReceiverIdentity;
    public $Description;
    public $Amount;
    public $CurrencyId;
    public $CallbackSupport;
    public $CallbackAddress;

    public function rules()
    {
        return [
            [['PayoutProviderKey', 'MerchantUniqueCode', 'ReceiverTitle', 'ReceiverAccount', 'Description', 'Amount', 'CurrencyId'], 'required'],
            [['Amount'], 'number'],
            [['CurrencyId'], 'integer'],
            [['CallbackSupport'], 'boolean'],
            [['PayoutProviderKey', 'MerchantGroupCode', 'MerchantUniqueCode', 'ReceiverTitle', 'ReceiverAccount', 'ReceiverIdentity', 'Description', 'CallbackAddress'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'PayoutProviderKey'  => $this->PayoutProviderKey,
            'MerchantGroupCode'  => $this->MerchantGroupCode,
            'MerchantUniqueCode' => $this->MerchantUniqueCode,
            'ReceiverTitle'      => $this->ReceiverTitle,
            'ReceiverAccount'    => $this->ReceiverAccount,
            'ReceiverIdentity'   => $this->ReceiverIdentity,
            'Description'        => $this->Description,
            'Amount'             => $this->Amount,
            'CurrencyId'         => $this->CurrencyId,
            'CallbackSupport'    => $this->CallbackSupport,
            'CallbackAddress'    => $this->CallbackAddress,
        ];
    }
}
