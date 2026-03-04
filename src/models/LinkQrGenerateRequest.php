<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class LinkQrGenerateRequest extends Model
{
    public $SalesType;
    public $PhotoBase64;
    public $ItemName;
    public $ItemDescription;
    public $ItemAmount;
    public $LanguageId;
    public $CurrencyId;
    public $StockTrack;
    public $StockCount;
    public $CallbackSupport;
    public $CallbackAddress;
    public $InstallmentSupport;
    public $InstallmentDynamic;
    public $NotificationSupport;
    public $NotificationEmail;
    public $NotificationPhone;
    public $MerchantOrderId;
    public $MerchantTrackId;

    public function rules()
    {
        return [
            [['SalesType', 'ItemName', 'ItemDescription', 'ItemAmount', 'CurrencyId', 'StockTrack', 'CallbackSupport', 'InstallmentSupport', 'NotificationSupport'], 'required'],
            [['SalesType', 'LanguageId', 'CurrencyId', 'StockCount', 'InstallmentDynamic'], 'integer'],
            [['ItemAmount'], 'number'],
            [['StockTrack', 'CallbackSupport', 'InstallmentSupport', 'NotificationSupport'], 'boolean'],
            [['ItemName', 'ItemDescription', 'PhotoBase64', 'CallbackAddress', 'NotificationEmail', 'NotificationPhone', 'MerchantOrderId', 'MerchantTrackId'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'SalesType'           => $this->SalesType,
            'PhotoBase64'         => $this->PhotoBase64,
            'ItemName'            => $this->ItemName,
            'ItemDescription'     => $this->ItemDescription,
            'ItemAmount'          => $this->ItemAmount,
            'LanguageId'          => $this->LanguageId,
            'CurrencyId'          => $this->CurrencyId,
            'StockTrack'          => $this->StockTrack,
            'StockCount'          => $this->StockCount,
            'CallbackSupport'     => $this->CallbackSupport,
            'CallbackAddress'     => $this->CallbackAddress,
            'InstallmentSupport'  => $this->InstallmentSupport,
            'InstallmentDynamic'  => $this->InstallmentDynamic,
            'NotificationSupport' => $this->NotificationSupport,
            'NotificationEmail'   => $this->NotificationEmail,
            'NotificationPhone'   => $this->NotificationPhone,
            'MerchantOrderId'     => $this->MerchantOrderId,
            'MerchantTrackId'     => $this->MerchantTrackId,
        ];
    }
}
