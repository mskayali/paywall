<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TempCardRequest model for Paywall API
 *
 * @property int $CardType
 * @property string $CardOwnerName
 * @property string $CardNumber
 * @property string $CardCvv
 * @property string $CardExpiryMonth
 * @property string $CardExpiryYear
 * @property string $CardNoFirst
 * @property string $CardNoLast
 * @property string $IdentityNumber
 * @property int $ExpiryMin
 */
class TempCardRequest extends Model
{
    public $CardType;
    public $CardOwnerName;
    public $CardNumber;
    public $CardCvv;
    public $CardExpiryMonth;
    public $CardExpiryYear;
    public $CardNoFirst;
    public $CardNoLast;
    public $IdentityNumber;
    public $ExpiryMin;

    public function rules()
    {
        return [
            [['CardType', 'CardOwnerName', 'ExpiryMin'], 'required'],
            [['CardType', 'ExpiryMin'], 'integer'],
            [[
                'CardOwnerName',
                'CardNumber',
                'CardCvv',
                'CardExpiryMonth',
                'CardExpiryYear',
                'CardNoFirst',
                'CardNoLast',
                'IdentityNumber'
            ], 'string'],
            [['ExpiryMin'], 'integer', 'min' => 0, 'max' => 30],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CardType' => 'Card Type (1: ECom, 2: Insurance)',
            'CardOwnerName' => 'Card Owner Name',
            'CardNumber' => 'Card Number (ECom)',
            'CardCvv' => 'Card CVV (ECom)',
            'CardExpiryMonth' => 'Card Expiry Month (ECom)',
            'CardExpiryYear' => 'Card Expiry Year (ECom)',
            'CardNoFirst' => 'Card First 8 (Insurance)',
            'CardNoLast' => 'Card Last 4 (Insurance)',
            'IdentityNumber' => 'Identity Number (Insurance)',
            'ExpiryMin' => 'Expiry Minute',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'CardType' => (int)$this->CardType,
            'CardOwnerName' => (string)$this->CardOwnerName,
            'CardNumber' => $this->CardNumber,
            'CardCvv' => $this->CardCvv,
            'CardExpiryMonth' => $this->CardExpiryMonth,
            'CardExpiryYear' => $this->CardExpiryYear,
            'CardNoFirst' => $this->CardNoFirst,
            'CardNoLast' => $this->CardNoLast,
            'IdentityNumber' => $this->IdentityNumber,
            'ExpiryMin' => (int)$this->ExpiryMin,
        ], fn($v) => $v !== null);
    }
}
