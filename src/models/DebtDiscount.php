<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $DiscountId
 * @property integer $DiscountOwnerType
 * @property integer $DiscountType
 * @property float $Discount
 */
class DebtDiscount extends Model
{
    public $DiscountId;
    public $DiscountOwnerType;
    public $DiscountType;
    public $Discount;

    public function rules()
    {
        return [
            [['DiscountId','DiscountOwnerType','DiscountType'], 'integer'],
            [['Discount'], 'number'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'DiscountId' => (int)$this->DiscountId,
            'DiscountOwnerType' => (int)$this->DiscountOwnerType,
            'DiscountType' => (int)$this->DiscountType,
            'Discount' => (float)$this->Discount,
        ];
    }
}
