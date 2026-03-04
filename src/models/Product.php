<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string|null $ProductId
 * @property string|null $ProductName
 * @property string|null $ProductCategory
 * @property string|null $ProductDescription
 * @property float|null $ProductAmount
 * @property int|null $MemberId
 * @property int|null $DiscountOwnerType
 * @property int|null $DiscountType
 * @property float|null $DiscountValue
 * @property int|null $CargoType
 * @property int|null $CargoCurrencyId
 * @property float|null $CargoCost
 * @property bool|null $MemberCustomCommission
 * @property float|null $MemberCommission
 * @property bool|null $MemberEarningCalculated
 * @property float|null $MemberEarning
 */
class Product extends Model
{
    public $ProductId;
    public $ProductName;
    public $ProductCategory;
    public $ProductDescription;
    public $ProductAmount;
    public $MemberId;
    public $DiscountOwnerType;
    public $DiscountType;
    public $DiscountValue;
    public $CargoType;
    public $CargoCurrencyId;
    public $CargoCost;
    public $MemberCustomCommission;
    public $MemberCommission;
    public $MemberEarningCalculated;
    public $MemberEarning;

    public function rules()
    {
        return [
            [['ProductId', 'ProductName', 'ProductCategory', 'ProductDescription', 'ProductAmount',],'required'],
            [['ProductId', 'ProductName', 'ProductCategory', 'ProductDescription'], 'string'],
            [['ProductAmount', 'DiscountValue', 'CargoCost', 'MemberCommission', 'MemberEarning'], 'number'],
            [['MemberId', 'DiscountOwnerType', 'DiscountType', 'CargoType', 'CargoCurrencyId'], 'integer'],
            [['MemberCustomCommission', 'MemberEarningCalculated'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product ID',
            'ProductName' => 'Product Name',
            'ProductCategory' => 'Product Category',
            'ProductDescription' => 'Product Description',
            'ProductAmount' => 'Product Amount',
            'MemberId' => 'Member ID',
            'DiscountOwnerType' => 'Discount Owner Type',
            'DiscountType' => 'Discount Type',
            'DiscountValue' => 'Discount Value',
            'CargoType' => 'Cargo Type',
            'CargoCurrencyId' => 'Cargo Currency ID',
            'CargoCost' => 'Cargo Cost',
            'MemberCustomCommission' => 'Member Custom Commission',
            'MemberCommission' => 'Member Commission',
            'MemberEarningCalculated' => 'Member Earning Calculated',
            'MemberEarning' => 'Member Earning',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'ProductId' => $this->ProductId,
            'ProductName' => $this->ProductName,
            'ProductCategory' => $this->ProductCategory,
            'ProductDescription' => $this->ProductDescription,
            'ProductAmount' => $this->ProductAmount !== null ? (float)$this->ProductAmount : null,
            'MemberId' => $this->MemberId !== null ? (int)$this->MemberId : null,
            'DiscountOwnerType' => $this->DiscountOwnerType !== null ? (int)$this->DiscountOwnerType : null,
            'DiscountType' => $this->DiscountType !== null ? (int)$this->DiscountType : null,
            'DiscountValue' => $this->DiscountValue !== null ? (float)$this->DiscountValue : null,
            'CargoType' => $this->CargoType !== null ? (int)$this->CargoType : null,
            'CargoCurrencyId' => $this->CargoCurrencyId !== null ? (int)$this->CargoCurrencyId : null,
            'CargoCost' => $this->CargoCost !== null ? (float)$this->CargoCost : null,
            'MemberCustomCommission' => $this->MemberCustomCommission !== null ? (bool)$this->MemberCustomCommission : null,
            'MemberCommission' => $this->MemberCommission !== null ? (float)$this->MemberCommission : null,
            'MemberEarningCalculated' => $this->MemberEarningCalculated !== null ? (bool)$this->MemberEarningCalculated : null,
            'MemberEarning' => $this->MemberEarning !== null ? (float)$this->MemberEarning : null,
        ], fn($v) => $v !== null);
    }
}
