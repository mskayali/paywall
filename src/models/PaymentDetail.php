<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Payment Detail Model for 3D Payment
 * 
 * @property float $Amount
 * @property string $MerchantUniqueCode
 * @property string|null $TrackingCode
 * @property bool|null $Half3D
 * @property string $MerchantSuccessBackUrl
 * @property string $MerchantFailBackUrl
 * @property string $ClientIP
 * @property int $CurrencyId
 * @property int $Installment
 * @property int|null $ChannelId
 * @property int|null $TagId
 * @property PayWatch|null $PayWatch
 * @property bool|null $PayWatchMultipleSupport
 * @property PayWatchMultiple|null $PayWatchMultiple
 * @property int|null $EndOfTheDay
 * @property int|null $RegionId
 * @property bool|null $ProviderBased
 * @property string|null $ProviderKey
 * @property bool|null $PosBased
 * @property int|null $PosId
 * @property MarketPlace|null $MarketPlace
 * @property bool|null $PayRouteByPass
 * @property int|null $PayRouteType
 * @property string|null $RouteGroupKey
 */
class PaymentDetail extends Model
{
    public $Amount;
    public $MerchantUniqueCode;
    public $TrackingCode;
    public $Half3D;
    public $MerchantSuccessBackUrl;
    public $MerchantFailBackUrl;
    public $ClientIP;
    public $CurrencyId;
    public $Installment;
    public $ChannelId;
    public $TagId;
    public $PayWatch;
    public $PayWatchMultipleSupport;
    public $PayWatchMultiple;
    public $EndOfTheDay;
    public $RegionId;
    public $ProviderBased;
    public $ProviderKey;
    public $PosBased;
    public $PosId;
    public $MarketPlace;
    public $PayRouteByPass;
    public $PayRouteType;
    public $RouteGroupKey;

    public function rules()
    {
        return [
            [['Amount', 'MerchantUniqueCode', 'MerchantSuccessBackUrl', 'MerchantFailBackUrl', 'ClientIP', 'CurrencyId', 'Installment'], 'required'],
            [['Amount'], 'number'],
            [['MerchantUniqueCode', 'TrackingCode', 'MerchantSuccessBackUrl', 'MerchantFailBackUrl', 'ClientIP', 'ProviderKey', 'RouteGroupKey'], 'string'],
            [['MerchantUniqueCode', 'MerchantSuccessBackUrl', 'MerchantFailBackUrl'], 'string', 'max' => 250],
            [['ClientIP'], 'string', 'max' => 15],
            [['CurrencyId', 'Installment', 'ChannelId', 'TagId', 'EndOfTheDay', 'PosId', 'PayRouteType'], 'integer'],
            [['RegionId'], 'integer', 'min' => 1],
            [['Half3D', 'PayWatchMultipleSupport', 'ProviderBased', 'PosBased', 'PayRouteByPass'], 'boolean'],
            [['PayWatch', 'PayWatchMultiple', 'MarketPlace'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Amount' => 'Payment Amount',
            'MerchantUniqueCode' => 'Merchant Unique Code',
            'TrackingCode' => 'Tracking Code',
            'Half3D' => 'Half 3D',
            'MerchantSuccessBackUrl' => 'Success Callback URL',
            'MerchantFailBackUrl' => 'Fail Callback URL',
            'ClientIP' => 'Client IP Address',
            'CurrencyId' => 'Currency',
            'Installment' => 'Installment',
            'ChannelId' => 'Channel ID',
            'TagId' => 'Tag ID',
            'PayWatch' => 'PayWatch Settings',
            'PayWatchMultipleSupport' => 'PayWatch Multiple Support',
            'PayWatchMultiple' => 'PayWatch Multiple Settings',
            'EndOfTheDay' => 'End of Day',
            'RegionId' => 'Region ID',
            'ProviderBased' => 'Provider Based',
            'ProviderKey' => 'Provider Key',
            'PosBased' => 'POS Based',
            'PosId' => 'POS ID',
            'MarketPlace' => 'MarketPlace Settings',
            'PayRouteByPass' => 'PayRoute Bypass',
            'PayRouteType' => 'PayRoute Type',
            'RouteGroupKey' => 'Route Group Key',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Amount' => (float)$this->Amount,
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
            'TrackingCode' => $this->TrackingCode,
            'Half3D' => $this->Half3D !== null ? (bool)$this->Half3D : null,
            'MerchantSuccessBackUrl' => $this->MerchantSuccessBackUrl,
            'MerchantFailBackUrl' => $this->MerchantFailBackUrl,
            'ClientIP' => $this->ClientIP,
            'CurrencyId' => (int)$this->CurrencyId,
            'Installment' => (int)$this->Installment,
            'ChannelId' => $this->ChannelId !== null ? (int)$this->ChannelId : null,
            'TagId' => $this->TagId !== null ? (int)$this->TagId : null,
            'PayWatch' => $this->PayWatch ? $this->PayWatch->toApiArray() : null,
            'PayWatchMultipleSupport' => $this->PayWatchMultipleSupport !== null ? (bool)$this->PayWatchMultipleSupport : null,
            'PayWatchMultiple' => $this->PayWatchMultiple ? $this->PayWatchMultiple->toApiArray() : null,
            'EndOfTheDay' => $this->EndOfTheDay !== null ? (int)$this->EndOfTheDay : null,
            'RegionId' => $this->RegionId !== null ? (int)$this->RegionId : null,
            'ProviderBased' => $this->ProviderBased !== null ? (bool)$this->ProviderBased : null,
            'ProviderKey' => $this->ProviderKey,
            'PosBased' => $this->PosBased !== null ? (bool)$this->PosBased : null,
            'PosId' => $this->PosId !== null ? (int)$this->PosId : null,
            'MarketPlace' => $this->MarketPlace ? $this->MarketPlace->toApiArray() : null,
            'PayRouteByPass' => $this->PayRouteByPass !== null ? (bool)$this->PayRouteByPass : null,
            'PayRouteType' => $this->PayRouteType !== null ? (int)$this->PayRouteType : null,
            'RouteGroupKey' => $this->RouteGroupKey,
        ], fn($v) => $v !== null);
    }
}