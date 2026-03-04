<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property integer $Day
 * @property boolean $ApplyAll
 */
class ProductEarningPostponeRequest extends Model
{
    public $ProductId;
    public $Day;
    public $ApplyAll;

    public function rules()
    {
        return [
            [['ProductId', 'Day'], 'required'],
            [['ProductId', 'Day'], 'integer'],
            [['ApplyAll'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'Day' => 'Day',
            'ApplyAll' => 'Apply All',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'Day' => (int)$this->Day,
            'ApplyAll' => $this->ApplyAll !== null ? (bool)$this->ApplyAll : null,
        ], static fn($value) => $value !== null);
    }
}
