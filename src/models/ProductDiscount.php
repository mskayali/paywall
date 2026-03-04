<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $DiscountOwnerType
 * @property integer $DiscountType
 * @property float $DiscountValue
 */
class ProductDiscount extends Model
{
    public $DiscountOwnerType;
    public $DiscountType;
    public $DiscountValue;

    public function rules()
    {
        return [
            [['DiscountOwnerType', 'DiscountType'], 'integer'],
            [['DiscountValue'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'DiscountOwnerType' => 'Discount Owner Type',
            'DiscountType' => 'Discount Type',
            'DiscountValue' => 'Discount Value',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'DiscountOwnerType' => (int)$this->DiscountOwnerType,
            'DiscountType' => (int)$this->DiscountType,
            'DiscountValue' => (float)$this->DiscountValue,
        ];
    }
}
