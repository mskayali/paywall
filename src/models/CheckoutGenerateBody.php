<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $Id
 * @property string $Guid
 * @property string $UniqueCode
 * @property float $Amount
 * @property string $Link
 */
class CheckoutGenerateBody extends Model
{
    public $Id;
    public $Guid;
    public $UniqueCode;
    public $Amount;
    public $Link;

    public function rules()
    {
        return [
            [['Id'], 'integer'],
            [['Guid', 'UniqueCode', 'Link'], 'string'],
            [['Amount'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Checkout ID',
            'Guid' => 'Checkout GUID',
            'UniqueCode' => 'Unique transaction code',
            'Amount' => 'Checkout amount',
            'Link' => 'Checkout page link',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (int)$this->Id,
            'Guid' => $this->Guid,
            'UniqueCode' => $this->UniqueCode,
            'Amount' => (float)$this->Amount,
            'Link' => $this->Link,
        ];
    }
}
