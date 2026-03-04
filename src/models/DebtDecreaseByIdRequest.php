<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property float $Debt
 */
class DebtDecreaseByIdRequest extends Model
{
    public $Id;
    public $Debt;

    public function rules()
    {
        return [
            [['Id', 'Debt'], 'required'],
            [['Id'], 'integer'],
            [['Debt'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Debt Id',
            'Debt' => 'Debt Amount to Decrease',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'Debt' => (float)$this->Debt,
        ], static fn($v) => $v !== null);
    }
}
