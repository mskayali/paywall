<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $Id
 * @property string $Guid
 * @property string $UniqueCode
 * @property int $LanguageId
 * @property int $CurrencyId
 * @property string $CurrencyName
 * @property float $Amount
 * @property int|null $Installment
 * @property bool $InstallmentSupport
 * @property bool $InstallmentDynamic
 * @property bool $ShowProduct
 * @property bool $ReceiverInfoSupport
 * @property bool $ReceiverAddressSupport
 * @property string $SuccessBackUrl
 * @property string|null $FailBackUrl
 * @property bool $CardWallSupport
 * @property int|null $CardWallExpirationMin
 * @property string $ExpiryTime
 * @property bool $AnyPayment
 * @property bool $SuccessPayment
 */
class CheckoutInquiryBody extends Model
{
    public $Id;
    public $Guid;
    public $UniqueCode;
    public $LanguageId;
    public $CurrencyId;
    public $CurrencyName;
    public $Amount;
    public $Installment;
    public $InstallmentSupport;
    public $InstallmentDynamic;
    public $ShowProduct;
    public $ReceiverInfoSupport;
    public $ReceiverAddressSupport;
    public $SuccessBackUrl;
    public $FailBackUrl;
    public $CardWallSupport;
    public $CardWallExpirationMin;
    public $ExpiryTime;
    public $AnyPayment;
    public $SuccessPayment;

    public function rules()
    {
        return [
            [['Id', 'LanguageId', 'CurrencyId', 'Installment', 'CardWallExpirationMin'], 'integer'],
            [['Guid', 'UniqueCode', 'CurrencyName', 'SuccessBackUrl', 'FailBackUrl', 'ExpiryTime'], 'string'],
            [['Amount'], 'number'],
            [['InstallmentSupport', 'InstallmentDynamic', 'ShowProduct', 'ReceiverInfoSupport', 'ReceiverAddressSupport', 'CardWallSupport', 'AnyPayment', 'SuccessPayment'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Checkout ID',
            'Guid' => 'Checkout GUID',
            'UniqueCode' => 'Unique transaction code',
            'LanguageId' => 'Language ID',
            'CurrencyId' => 'Currency ID',
            'CurrencyName' => 'Currency name',
            'Amount' => 'Payment amount',
            'Installment' => 'Installment',
            'InstallmentSupport' => 'Installment support',
            'InstallmentDynamic' => 'Dynamic installment support',
            'ShowProduct' => 'Show product details',
            'ReceiverInfoSupport' => 'Receiver info support',
            'ReceiverAddressSupport' => 'Receiver address support',
            'SuccessBackUrl' => 'Success redirect URL',
            'FailBackUrl' => 'Fail redirect URL',
            'CardWallSupport' => 'CardWall support',
            'CardWallExpirationMin' => 'CardWall expiration (minutes)',
            'ExpiryTime' => 'Expiry time',
            'AnyPayment' => 'Any payment made',
            'SuccessPayment' => 'Was there a successful payment?',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (int)$this->Id,
            'Guid' => $this->Guid,
            'UniqueCode' => $this->UniqueCode,
            'LanguageId' => (int)$this->LanguageId,
            'CurrencyId' => (int)$this->CurrencyId,
            'CurrencyName' => $this->CurrencyName,
            'Amount' => (float)$this->Amount,
            'Installment' => $this->Installment !== null ? (int)$this->Installment : null,
            'InstallmentSupport' => (bool)$this->InstallmentSupport,
            'InstallmentDynamic' => (bool)$this->InstallmentDynamic,
            'ShowProduct' => (bool)$this->ShowProduct,
            'ReceiverInfoSupport' => (bool)$this->ReceiverInfoSupport,
            'ReceiverAddressSupport' => (bool)$this->ReceiverAddressSupport,
            'SuccessBackUrl' => $this->SuccessBackUrl,
            'FailBackUrl' => $this->FailBackUrl,
            'CardWallSupport' => (bool)$this->CardWallSupport,
            'CardWallExpirationMin' => $this->CardWallExpirationMin !== null ? (int)$this->CardWallExpirationMin : null,
            'ExpiryTime' => $this->ExpiryTime,
            'AnyPayment' => (bool)$this->AnyPayment,
            'SuccessPayment' => (bool)$this->SuccessPayment,
        ];
    }
}
