<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormProduct extends Model
{
    public $ProductId;
    public $ProductName;
    public $ProductCategory;
    public $ProductDescription;
    public $ProductAmount;

    public function rules()
    {
        return [
            [['ProductId', 'ProductName', 'ProductCategory', 'ProductAmount'], 'required'],
            [['ProductAmount'], 'number'],
            [['ProductId', 'ProductName', 'ProductCategory', 'ProductDescription'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'ProductId' => $this->ProductId,
            'ProductName' => $this->ProductName,
            'ProductCategory' => $this->ProductCategory,
            'ProductDescription' => $this->ProductDescription,
            'ProductAmount' => $this->ProductAmount,
        ];
    }
}
