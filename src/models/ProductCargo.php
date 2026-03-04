<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $CurrencyId
 * @property integer $CargoOwnerType
 * @property float $CargoCost
 */
class ProductCargo extends Model
{
    public $CurrencyId;
    public $CargoOwnerType;
    public $CargoCost;

    public function rules()
    {
        return [
            [['CurrencyId', 'CargoOwnerType'], 'integer'],
            [['CargoCost'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CurrencyId' => 'Currency Id',
            'CargoOwnerType' => 'Cargo Owner Type',
            'CargoCost' => 'Cargo Cost',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'CurrencyId' => (int)$this->CurrencyId,
            'CargoOwnerType' => (int)$this->CargoOwnerType,
            'CargoCost' => (float)$this->CargoCost,
        ];
    }
}
