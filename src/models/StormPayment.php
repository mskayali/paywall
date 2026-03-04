<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormPayment extends Model
{
    public $Customer;
    public $Product;
    public $Card;

    public function rules()
    {
        return [
            [['Customer', 'Product'], 'required'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Customer' => $this->Customer ? $this->Customer->toApiArray() : null,
            'Product' => $this->Product ? $this->Product->toApiArray() : null,
            'Card' => $this->Card ? $this->Card->toApiArray() : null,
        ];
    }
}
