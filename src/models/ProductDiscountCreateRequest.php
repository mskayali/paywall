<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property integer $DiscountOwnerType
 * @property integer $DiscountType
 * @property float $DiscountValue
 */
class ProductDiscountCreateRequest extends Model
{
    public $ProductId;
    public $DiscountOwnerType;
    public $DiscountType;
    public $DiscountValue;

    public function rules()
    {
        return [
            [['ProductId', 'DiscountOwnerType', 'DiscountType', 'DiscountValue'], 'required'],
            [['ProductId', 'DiscountOwnerType', 'DiscountType'], 'integer'],
            [['DiscountValue'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'DiscountOwnerType' => 'Discount Owner Type',
            'DiscountType' => 'Discount Type',
            'DiscountValue' => 'Discount Value',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'DiscountOwnerType' => (int)$this->DiscountOwnerType,
            'DiscountType' => (int)$this->DiscountType,
            'DiscountValue' => (float)$this->DiscountValue,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
