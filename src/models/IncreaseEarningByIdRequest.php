<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property float $Earning
 */
class IncreaseEarningByIdRequest extends Model
{
    public $Id;
    public $Earning;

    public function rules()
    {
        return [
            [['Id', 'Earning'], 'required'],
            [['Id'], 'integer'],
            [['Earning'], 'number'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Earning Id',
            'Earning' => 'Increase Amount',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'Earning' => (float)$this->Earning,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
