<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutMemberRequest extends Model
{
    public $PayoutProviderKey;
    public $MerchantGroupCode;
    public $MerchantUniqueCode;
    public $MemberId;
    public $Description;
    public $Amount;
    public $CurrencyId;
    public $CallbackSupport;
    public $CallbackAddress;

    public function rules()
    {
        return [
            [['PayoutProviderKey', 'MerchantUniqueCode', 'MemberId', 'Description', 'Amount', 'CurrencyId'], 'required'],
            [['MemberId', 'CurrencyId'], 'integer'],
            [['Amount'], 'number'],
            [['CallbackSupport'], 'boolean'],
            [['PayoutProviderKey', 'MerchantGroupCode', 'MerchantUniqueCode', 'Description', 'CallbackAddress'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'PayoutProviderKey'   => $this->PayoutProviderKey,
            'MerchantGroupCode'   => $this->MerchantGroupCode,
            'MerchantUniqueCode'  => $this->MerchantUniqueCode,
            'MemberId'            => $this->MemberId,
            'Description'         => $this->Description,
            'Amount'              => $this->Amount,
            'CurrencyId'          => $this->CurrencyId,
            'CallbackSupport'     => $this->CallbackSupport,
            'CallbackAddress'     => $this->CallbackAddress,
        ];
    }
}
