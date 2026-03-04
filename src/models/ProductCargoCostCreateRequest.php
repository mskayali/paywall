<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property integer $CargoOwnerType
 * @property float $CargoCost
 */
class ProductCargoCostCreateRequest extends Model
{
    public $ProductId;
    public $CargoOwnerType;
    public $CargoCost;

    public function rules()
    {
        return [
            [['ProductId', 'CargoOwnerType', 'CargoCost'], 'required'],
            [['ProductId', 'CargoOwnerType'], 'integer'],
            [['CargoCost'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'CargoOwnerType' => 'Cargo Owner Type',
            'CargoCost' => 'Cargo Cost',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'CargoOwnerType' => (int)$this->CargoOwnerType,
            'CargoCost' => (float)$this->CargoCost,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
