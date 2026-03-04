<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property integer $DiscountOwnerType
 * @property integer $DiscountType
 * @property float $DiscountValue
 */
class ProductDiscountBody extends Model
{
    public $Id;
    public $DiscountOwnerType;
    public $DiscountType;
    public $DiscountValue;

    public function rules()
    {
        return [
            [['Id', 'DiscountOwnerType', 'DiscountType'], 'integer'],
            [['DiscountValue'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Id',
            'DiscountOwnerType' => 'Discount Owner Type',
            'DiscountType' => 'Discount Type',
            'DiscountValue' => 'Discount Value',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Id' => (int)$this->Id,
            'DiscountOwnerType' => (int)$this->DiscountOwnerType,
            'DiscountType' => (int)$this->DiscountType,
            'DiscountValue' => (float)$this->DiscountValue,
        ];
    }
}
