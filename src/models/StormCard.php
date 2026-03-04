<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormCard extends Model
{
    public $OwnerName;
    public $Number;
    public $IdentityNumber;
    public $CardNoFirst;
    public $CardNoLast;
    public $ExpireMonth;
    public $ExpireYear;
    public $Cvv;

    public function rules()
    {
        return [
            [['OwnerName', 'Number', 'ExpireMonth', 'ExpireYear', 'Cvv'], 'required'],
            [['OwnerName', 'Number', 'IdentityNumber', 'CardNoFirst', 'CardNoLast', 'ExpireMonth', 'ExpireYear', 'Cvv'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'OwnerName' => $this->OwnerName,
            'Number' => $this->Number,
            'IdentityNumber' => $this->IdentityNumber,
            'CardNoFirst' => $this->CardNoFirst,
            'CardNoLast' => $this->CardNoLast,
            'ExpireMonth' => $this->ExpireMonth,
            'ExpireYear' => $this->ExpireYear,
            'Cvv' => $this->Cvv,
        ];
    }
}
