<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentAsyncSaleRequest model for Paywall API
 *
 * @property string $TerminalId
 * @property string $TerminalTagCode
 * @property string $MerchantUniqueCode
 * @property string $DisplayCode
 * @property float $Amount
 * @property int $CurrencyId
 * @property Method[] $Methods
 * @property string $CallbackAddress
 * @property bool $SplitPaymentSupport
 * @property Customer $Customer
 * @property Product[] $Products
 * @property bool $SkipPrintCustomer
 * @property bool $SkipPrintMerchant
 * @property bool $SkipPaymentOptionScreen
 * @property ReceiptOptions $ReceiptOptions
 */
class PaymentAsyncSaleRequest extends Model
{
    public $TerminalId;
    public $TerminalTagCode;
    public $MerchantUniqueCode;
    public $DisplayCode;
    public $Amount;
    public $CurrencyId;
    public $Methods = [];
    public $CallbackAddress;
    public $SplitPaymentSupport = false;
    public $Customer;
    public $Products = [];
    public $SkipPrintCustomer = false;
    public $SkipPrintMerchant = false;
    public $SkipPaymentOptionScreen = false;
    public $ReceiptOptions;

    public function rules()
    {
        return [
            [['MerchantUniqueCode', 'Amount', 'CurrencyId', 'Products'], 'required'],
            [['TerminalId', 'TerminalTagCode', 'MerchantUniqueCode', 'DisplayCode', 'CallbackAddress'], 'string'],
            [['Amount'], 'number'],
            [['CurrencyId'], 'integer'],
            [['SplitPaymentSupport', 'SkipPrintCustomer', 'SkipPrintMerchant', 'SkipPaymentOptionScreen'], 'boolean'],
            [['Products', 'Methods'], 'safe'],
            [['Customer', 'ReceiptOptions'], 'safe'],
        ];
    }

    public function toApiArray()
    {
        $data = [
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
            'Amount' => (float)$this->Amount,
            'CurrencyId' => (int)$this->CurrencyId,
            'SplitPaymentSupport' => (bool)$this->SplitPaymentSupport,
            'SkipPrintCustomer' => (bool)$this->SkipPrintCustomer,
            'SkipPrintMerchant' => (bool)$this->SkipPrintMerchant,
            'SkipPaymentOptionScreen' => (bool)$this->SkipPaymentOptionScreen,
        ];

        if ($this->TerminalId) {
            $data['TerminalId'] = $this->TerminalId;
        }
        if ($this->TerminalTagCode) {
            $data['TerminalTagCode'] = $this->TerminalTagCode;
        }
        if ($this->DisplayCode) {
            $data['DisplayCode'] = $this->DisplayCode;
        }
        if ($this->CallbackAddress) {
            $data['CallbackAddress'] = $this->CallbackAddress;
        }

        if (!empty($this->Methods)) {
            $data['Methods'] = array_map(fn($m) => $m instanceof Method ? $m->toApiArray() : $m, $this->Methods);
        }
        if (!empty($this->Products)) {
            $data['Products'] = array_map(fn($p) => $p instanceof Product ? $p->toApiArray() : $p, $this->Products);
        }
        if ($this->Customer instanceof Customer) {
            $data['Customer'] = $this->Customer->toApiArray();
        }
        if ($this->ReceiptOptions instanceof ReceiptOptions) {
            $data['ReceiptOptions'] = $this->ReceiptOptions->toApiArray();
        }

        return $data;
    }
}
