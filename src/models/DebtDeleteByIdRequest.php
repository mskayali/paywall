<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 */
class DebtDeleteByIdRequest extends Model
{
    public $Id;

    public function rules()
    {
        return [
            [['Id'], 'required'],
            [['Id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Debt Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
        ], static fn($v) => $v !== null);
    }
}
