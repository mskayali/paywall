<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property float $Earning
 * @property boolean $ApplyAll
 */
class ProductEarningIncreaseRequest extends Model
{
    public $ProductId;
    public $Earning;
    public $ApplyAll;

    public function rules()
    {
        return [
            [['ProductId', 'Earning'], 'required'],
            [['ProductId'], 'integer'],
            [['Earning'], 'number'],
            [['ApplyAll'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'Earning' => 'Earning',
            'ApplyAll' => 'Apply All',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'Earning' => (float)$this->Earning,
            'ApplyAll' => $this->ApplyAll !== null ? (bool)$this->ApplyAll : null,
        ], static fn($value) => $value !== null);
    }
}
