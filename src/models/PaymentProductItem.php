<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentProductItem model for Paywall API
 *
 * @property string $Id
 * @property string $Name
 * @property float $Amount
 * @property int $Quantity
 * @property int $TaxGroupId
 * @property string $TaxGroupName
 * @property int $UnitCodeId
 * @property string $UnitCodeName
 */
class PaymentProductItem extends Model
{
    public $Id;
    public $Name;
    public $Amount;
    public $Quantity;
    public $TaxGroupId;
    public $TaxGroupName;
    public $UnitCodeId;
    public $UnitCodeName;

    public function rules()
    {
        return [
            [['Id', 'Name', 'TaxGroupName', 'UnitCodeName'], 'string'],
            [['Amount'], 'number'],
            [['Quantity', 'TaxGroupId', 'UnitCodeId'], 'integer'],
        ];
    }
}
