<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $CargoId
 * @property integer $CargoOwnerType
 * @property float $CargoCost
 */
class DebtCargo extends Model
{
    public $CargoId;
    public $CargoOwnerType;
    public $CargoCost;

    public function rules()
    {
        return [
            [['CargoId','CargoOwnerType'], 'integer'],
            [['CargoCost'], 'number'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'CargoId' => (int)$this->CargoId,
            'CargoOwnerType' => (int)$this->CargoOwnerType,
            'CargoCost' => (float)$this->CargoCost,
        ];
    }
}
