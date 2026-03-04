<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Card Model for 3D Payment
 * 
 * @property string $OwnerName
 * @property string $Number
 * @property string $ExpireMonth
 * @property string $ExpireYear
 * @property string $Cvv
 * @property bool|null $ForceCvv
 * @property string|null $UniqueCode
 * @property string|null $TempCardToken
 * @property Partner|null $Partner
 * @property CardSave|null $CardSave
 */
class PaymentCard extends Model
{
    public $OwnerName;
    public $Number;
    public $ExpireMonth;
    public $ExpireYear;
    public $Cvv;
    public $ForceCvv;
    public $UniqueCode;
    public $TempCardToken;
    public $Partner;
    public $CardSave;

    public function rules()
    {
        return [
            [['OwnerName', 'Number', 'ExpireMonth', 'ExpireYear', 'Cvv'], 'required', 'when' => function($model) {
                return empty($model->UniqueCode) && empty($model->TempCardToken);
            }],
            [['OwnerName'], 'string', 'max' => 60],
            [['Number'], 'string', 'max' => 20],
            [['ExpireMonth', 'ExpireYear', 'Cvv', 'UniqueCode', 'TempCardToken'], 'string'],
            [['ForceCvv'], 'boolean'],
            [['Partner', 'CardSave'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'OwnerName' => 'Card Owner Name',
            'Number' => 'Card Number',
            'ExpireMonth' => 'Expiry Month',
            'ExpireYear' => 'Expiry Year',
            'Cvv' => 'CVV',
            'ForceCvv' => 'Force CVV',
            'UniqueCode' => 'Unique Code (Saved Card)',
            'TempCardToken' => 'Temporary Card Token',
            'Partner' => 'Partner Information',
            'CardSave' => 'Card Save Settings',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'OwnerName' => $this->OwnerName,
            'Number' => $this->Number,
            'ExpireMonth' => $this->ExpireMonth,
            'ExpireYear' => $this->ExpireYear,
            'Cvv' => $this->Cvv,
            'ForceCvv' => $this->ForceCvv !== null ? (bool)$this->ForceCvv : null,
            'UniqueCode' => $this->UniqueCode,
            'TempCardToken' => $this->TempCardToken,
            'Partner' => $this->Partner ? $this->Partner->toApiArray() : null,
            'CardSave' => $this->CardSave ? $this->CardSave->toApiArray() : null,
        ], fn($v) => $v !== null);
    }
}