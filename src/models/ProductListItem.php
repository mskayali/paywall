<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property integer $MemberId
 * @property string|null $ProductId
 * @property string $ProductName
 * @property string $ProductCategory
 * @property string $ProductDescription
 * @property float $ProductAmount
 * @property boolean $IsMarketPlaceSales
 * @property ProductCargo $Cargo
 * @property ProductDiscount $Discount
 */
class ProductListItem extends Model
{
    public $Id;
    public $MemberId;
    public $ProductId;
    public $ProductName;
    public $ProductCategory;
    public $ProductDescription;
    public $ProductAmount;
    public $IsMarketPlaceSales;
    public $Cargo;
    public $Discount;

    public function rules()
    {
        return [
            [['Id', 'MemberId'], 'integer'],
            [['ProductId', 'ProductName', 'ProductCategory', 'ProductDescription'], 'string'],
            [['ProductAmount'], 'number'],
            [['IsMarketPlaceSales'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Id',
            'MemberId' => 'Member Id',
            'ProductId' => 'Product Id',
            'ProductName' => 'Product Name',
            'ProductCategory' => 'Product Category',
            'ProductDescription' => 'Product Description',
            'ProductAmount' => 'Product Amount',
            'IsMarketPlaceSales' => 'Is MarketPlace Sales',
            'Cargo' => 'Cargo',
            'Discount' => 'Discount',
        ];
    }

    public function load($data, $formName = null)
    {
        parent::load($data, $formName);

        if (isset($data['Cargo']) && is_array($data['Cargo'])) {
            $this->Cargo = new ProductCargo();
            $this->Cargo->load($data['Cargo'], '');
        }

        if (isset($data['Discount']) && is_array($data['Discount'])) {
            $this->Discount = new ProductDiscount();
            $this->Discount->load($data['Discount'], '');
        }

        return true;
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'MemberId' => (int)$this->MemberId,
            'ProductId' => $this->ProductId,
            'ProductName' => $this->ProductName,
            'ProductCategory' => $this->ProductCategory,
            'ProductDescription' => $this->ProductDescription,
            'ProductAmount' => (float)$this->ProductAmount,
            'IsMarketPlaceSales' => (bool)$this->IsMarketPlaceSales,
            'Cargo' => $this->Cargo ? $this->Cargo->toApiArray() : null,
            'Discount' => $this->Discount ? $this->Discount->toApiArray() : null,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
