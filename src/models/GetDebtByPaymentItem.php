<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $DebtId
 * @property integer $Type
 * @property string $TypeName
 * @property integer $MemberId
 * @property string $MemberName
 * @property integer $CurrencyId
 * @property string $Currency
 * @property integer $ProductId
 * @property float $ProductAmount
 * @property float $DebtAmount
 * @property integer $DebtStatusId
 * @property integer $DebtTransactionId
 * @property DebtCargo|null $Cargo
 * @property DebtDiscount|null $Discount
 * @property string $CalculationDateTime
 */
class GetDebtByPaymentItem extends Model
{
    public $DebtId;
    public $Type;
    public $TypeName;
    public $MemberId;
    public $MemberName;
    public $CurrencyId;
    public $Currency;
    public $ProductId;
    public $ProductAmount;
    public $DebtAmount;
    public $DebtStatusId;
    public $DebtTransactionId;
    public $Cargo;
    public $Discount;
    public $CalculationDateTime;

    public function rules()
    {
        return [
            [['DebtId','Type','MemberId','CurrencyId','ProductId','DebtStatusId','DebtTransactionId'], 'integer'],
            [['ProductAmount','DebtAmount'], 'number'],
            [['TypeName','MemberName','Currency','CalculationDateTime'], 'string'],
        ];
    }

    public function load($data, $formName = null)
    {
        $this->DebtId = $data['DebtId'] ?? null;
        $this->Type = $data['Type'] ?? null;
        $this->TypeName = $data['TypeName'] ?? null;
        $this->MemberId = $data['MemberId'] ?? null;
        $this->MemberName = $data['MemberName'] ?? null;
        $this->CurrencyId = $data['CurrencyId'] ?? null;
        $this->Currency = $data['Currency'] ?? null;
        $this->ProductId = $data['ProductId'] ?? null;
        $this->ProductAmount = $data['ProductAmount'] ?? null;
        $this->DebtAmount = $data['DebtAmount'] ?? null;
        $this->DebtStatusId = $data['DebtStatusId'] ?? null;
        $this->DebtTransactionId = $data['DebtTransactionId'] ?? null;
        $this->CalculationDateTime = $data['CalculationDateTime'] ?? null;

        if (isset($data['Cargo']) && is_array($data['Cargo'])) {
            $this->Cargo = new DebtCargo();
            $this->Cargo->load($data['Cargo'], '');
        }

        if (isset($data['Discount']) && is_array($data['Discount'])) {
            $this->Discount = new DebtDiscount();
            $this->Discount->load($data['Discount'], '');
        }

        return true;
    }

    public function toApiArray(): array
    {
        return [
            'DebtId' => (int)$this->DebtId,
            'Type' => (int)$this->Type,
            'TypeName' => (string)$this->TypeName,
            'MemberId' => (int)$this->MemberId,
            'MemberName' => (string)$this->MemberName,
            'CurrencyId' => (int)$this->CurrencyId,
            'Currency' => (string)$this->Currency,
            'ProductId' => (int)$this->ProductId,
            'ProductAmount' => (float)$this->ProductAmount,
            'DebtAmount' => (float)$this->DebtAmount,
            'DebtStatusId' => (int)$this->DebtStatusId,
            'DebtTransactionId' => (int)$this->DebtTransactionId,
            'Cargo' => $this->Cargo ? $this->Cargo->toApiArray() : null,
            'Discount' => $this->Discount ? $this->Discount->toApiArray() : null,
            'CalculationDateTime' => $this->CalculationDateTime,
        ];
    }
}
