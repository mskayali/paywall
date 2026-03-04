<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutQueryData extends Model
{
    public $PayoutConnectionId;
    public $PayoutProviderKey;
    public $PayoutTransactionId;
    public $CurrencyId;
    public $MerchantUniqueCode;
    public $UniqueCode;
    public $Amount;
    public $Description;
    public $ReceiverTitle;
    public $ReceiverIban;
    public $ReceiverAccountNumber;
    public $ChannelId;
    public $Channel;
    public $StatusId;
    public $Status;
    public $TypeId;
    public $Type;
    public $Ip;
    public $DateTime;

    public function rules()
    {
        return [
            [['PayoutConnectionId', 'PayoutTransactionId', 'CurrencyId', 'ChannelId', 'StatusId', 'TypeId'], 'integer'],
            [['Amount'], 'number'],
            [['PayoutProviderKey', 'MerchantUniqueCode', 'UniqueCode', 'Description', 'ReceiverTitle', 'ReceiverIban', 'ReceiverAccountNumber', 'Channel', 'Status', 'Type', 'Ip', 'DateTime'], 'string'],
        ];
    }
}
