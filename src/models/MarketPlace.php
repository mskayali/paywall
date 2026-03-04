<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * MarketPlace Model for 3D Payment
 * 
 * @property float $BasketAmount
 */
class MarketPlace extends Model
{
    public $BasketAmount;

    public function rules()
    {
        return [
            [['BasketAmount'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'BasketAmount' => 'Basket Amount',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'BasketAmount' => $this->BasketAmount !== null ? (float)$this->BasketAmount : null,
        ], fn($v) => $v !== null);
    }
}