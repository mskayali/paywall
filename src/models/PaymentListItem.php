<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentListItem model for Paywall API
 *
 * @property string $Id
 * @property string $TerminalId
 * @property string $ConnectionId
 * @property string $ConnectionName
 * @property int $ProviderId
 * @property string $ProviderName
 * @property int $BrandId
 * @property string $BrandName
 * @property int $RegionId
 * @property string $RegionName
 * @property string $MerchantUniqueCode
 * @property string $DisplayCode
 * @property float $Amount
 * @property int $PaymentChannelId
 * @property string $PaymentChannelName
 * @property int $CurrencyId
 * @property string $CurrencyName
 * @property string $IP
 * @property string $PaymentRequestActivityId
 * @property int $PaymentTypeId
 * @property string $PaymentTypeName
 * @property int $PaymentStatusId
 * @property string $PaymentStatusName
 * @property string $Date
 */
class PaymentListItem extends Model
{
    public $Id;
    public $TerminalId;
    public $ConnectionId;
    public $ConnectionName;
    public $ProviderId;
    public $ProviderName;
    public $BrandId;
    public $BrandName;
    public $RegionId;
    public $RegionName;
    public $MerchantUniqueCode;
    public $DisplayCode;
    public $Amount;
    public $PaymentChannelId;
    public $PaymentChannelName;
    public $CurrencyId;
    public $CurrencyName;
    public $IP;
    public $PaymentRequestActivityId;
    public $PaymentTypeId;
    public $PaymentTypeName;
    public $PaymentStatusId;
    public $PaymentStatusName;
    public $Date;

    public function rules()
    {
        return [
            [['Id', 'TerminalId', 'ConnectionId', 'ConnectionName', 'ProviderName', 'BrandName', 'RegionName', 'MerchantUniqueCode', 'DisplayCode', 'PaymentChannelName', 'CurrencyName', 'IP', 'PaymentRequestActivityId', 'PaymentTypeName', 'PaymentStatusName', 'Date'], 'string'],
            [['ProviderId', 'BrandId', 'RegionId', 'PaymentChannelId', 'CurrencyId', 'PaymentTypeId', 'PaymentStatusId'], 'integer'],
            [['Amount'], 'number'],
        ];
    }
}
