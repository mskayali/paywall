<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class MainBalanceData extends Model
{
    public $TotalBalance;
    public $LockedBalance;
    public $AvailableBalance;

    public function rules()
    {
        return [
            [['TotalBalance', 'LockedBalance', 'AvailableBalance'], 'number'],
        ];
    }
}
