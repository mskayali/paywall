<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $UniqueCode
 * @property float $Amount
 * @property int|null $LanguageId
 * @property int $CurrencyId
 * @property bool $CallbackSupport
 * @property string|null $CallbackAddress
 * @property bool $InstallmentSupport
 * @property bool|null $InstallmentDynamic
 * @property string $SuccessBackUrl
 * @property string $FailBackUrl
 * @property bool $Force3D
 * @property bool $ShowProduct
 * @property string|null $ExpireDateTime
 * @property Product[]|null $Products
 * @property Customer|null $Customer
 * @property bool|null $CardWallSupport
 * @property string|null $CardWallRelationalId1
 * @property string|null $CardWallRelationalId2
 * @property string|null $CardWallRelationalId3
 * @property bool|null $PayWatchSupport
 * @property int|null $PayWatchMin
 * @property string|null $PayWatchCallbackAddress
 * @property bool|null $MasterpassSupport
 * @property bool|null $UseMasterpassAlternative
 * @property string|null $RouteGroupKey
 * @property bool|null $SupportCampaign
 * @property bool|null $SupportReward
 */
class CheckoutGenerateRequest extends Model
{
    public $UniqueCode;
    public $Amount;
    public $LanguageId;
    public $CurrencyId;
    public $CallbackSupport;
    public $CallbackAddress;
    public $InstallmentSupport;
    public $InstallmentDynamic;
    public $SuccessBackUrl;
    public $FailBackUrl;
    public $Force3D;
    public $ShowProduct;
    public $ExpireDateTime;
    public $Products = [];
    public $Customer;
    public $CardWallSupport;
    public $CardWallRelationalId1;
    public $CardWallRelationalId2;
    public $CardWallRelationalId3;
    public $PayWatchSupport;
    public $PayWatchMin;
    public $PayWatchCallbackAddress;
    public $MasterpassSupport;
    public $UseMasterpassAlternative;
    public $RouteGroupKey;
    public $SupportCampaign;
    public $SupportReward;

    public function rules()
    {
        return [
            [['UniqueCode', 'Amount', 'CurrencyId', 'CallbackSupport', 'InstallmentSupport', 'SuccessBackUrl', 'FailBackUrl', 'Force3D', 'ShowProduct'], 'required'],
            [['UniqueCode', 'CallbackAddress', 'SuccessBackUrl', 'FailBackUrl', 'CardWallRelationalId1', 'CardWallRelationalId2', 'CardWallRelationalId3', 'PayWatchCallbackAddress', 'RouteGroupKey'], 'string'],
            [['Amount'], 'number'],
            [['LanguageId', 'CurrencyId', 'PayWatchMin'], 'integer'],
            [['CallbackSupport', 'InstallmentSupport', 'InstallmentDynamic', 'Force3D', 'ShowProduct', 'CardWallSupport', 'PayWatchSupport', 'MasterpassSupport', 'UseMasterpassAlternative', 'SupportCampaign', 'SupportReward'], 'boolean'],
            ['PayWatchMin', 'integer', 'min' => 5, 'max' => 20],
            [['ExpireDateTime'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'UniqueCode' => 'Unique transaction/order code',
            'Amount' => 'Payment Amount',
            'LanguageId' => 'Language',
            'CurrencyId' => 'Currency',
            'CallbackSupport' => 'Enable callback',
            'CallbackAddress' => 'Callback URL',
            'InstallmentSupport' => 'Enable installments',
            'InstallmentDynamic' => 'Dynamic installment',
            'SuccessBackUrl' => 'Success redirect URL',
            'FailBackUrl' => 'Fail redirect URL',
            'Force3D' => 'Force 3D Secure',
            'ShowProduct' => 'Show product details',
            'ExpireDateTime' => 'Expiration datetime',
            'Products' => 'Product list',
            'Customer' => 'Customer information',
            'CardWallSupport' => 'Enable CardWall',
            'CardWallRelationalId1' => 'CardWall relation ID 1',
            'CardWallRelationalId2' => 'CardWall relation ID 2',
            'CardWallRelationalId3' => 'CardWall relation ID 3',
            'PayWatchSupport' => 'Enable PayWatch',
            'PayWatchMin' => 'PayWatch min minutes',
            'PayWatchCallbackAddress' => 'PayWatch callback URL',
            'MasterpassSupport' => 'Enable Masterpass',
            'UseMasterpassAlternative' => 'Use Masterpass alternative providers',
            'RouteGroupKey' => 'RouteGroup key',
            'SupportCampaign' => 'Enable campaign support',
            'SupportReward' => 'Enable reward support',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'UniqueCode' => (string)$this->UniqueCode,
            'Amount' => (float)$this->Amount,
            'LanguageId' => $this->LanguageId !== null ? (int)$this->LanguageId : null,
            'CurrencyId' => (int)$this->CurrencyId,
            'CallbackSupport' => (bool)$this->CallbackSupport,
            'CallbackAddress' => $this->CallbackAddress,
            'InstallmentSupport' => (bool)$this->InstallmentSupport,
            'InstallmentDynamic' => $this->InstallmentDynamic !== null ? (bool)$this->InstallmentDynamic : null,
            'SuccessBackUrl' => $this->SuccessBackUrl,
            'FailBackUrl' => $this->FailBackUrl,
            'Force3D' => (bool)$this->Force3D,
            'ShowProduct' => (bool)$this->ShowProduct,
            'ExpireDateTime' => $this->ExpireDateTime,
            'Products' => !empty($this->Products) ? array_map(fn($p) => $p->toApiArray(), $this->Products) : null,
            'Customer' => $this->Customer ? $this->Customer->toApiArray() : null,
            'CardWallSupport' => $this->CardWallSupport,
            'CardWallRelationalId1' => $this->CardWallRelationalId1,
            'CardWallRelationalId2' => $this->CardWallRelationalId2,
            'CardWallRelationalId3' => $this->CardWallRelationalId3,
            'PayWatchSupport' => $this->PayWatchSupport,
            'PayWatchMin' => $this->PayWatchMin !== null ? (int)$this->PayWatchMin : null,
            'PayWatchCallbackAddress' => $this->PayWatchCallbackAddress,
            'MasterpassSupport' => $this->MasterpassSupport,
            'UseMasterpassAlternative' => $this->UseMasterpassAlternative,
            'RouteGroupKey' => $this->RouteGroupKey,
            'SupportCampaign' => $this->SupportCampaign,
            'SupportReward' => $this->SupportReward,
        ], fn($v) => $v !== null);
    }
}
