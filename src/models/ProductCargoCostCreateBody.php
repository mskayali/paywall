<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property integer $CurrencyId
 * @property integer $CargoOwnerType
 * @property float $CargoCost
 */
class ProductCargoCostCreateBody extends Model
{
    public $Id;
    public $CurrencyId;
    public $CargoOwnerType;
    public $CargoCost;

    public function rules()
    {
        return [
            [['Id', 'CurrencyId', 'CargoOwnerType'], 'integer'],
            [['CargoCost'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Id',
            'CurrencyId' => 'Currency Id',
            'CargoOwnerType' => 'Cargo Owner Type',
            'CargoCost' => 'Cargo Cost',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Id' => (int)$this->Id,
            'CurrencyId' => (int)$this->CurrencyId,
            'CargoOwnerType' => (int)$this->CargoOwnerType,
            'CargoCost' => (float)$this->CargoCost,
        ];
    }
}
