<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $Nickname
 * @property string $HolderName
 * @property string $CardBin
 * @property string $CardLastFour
 * @property string $Identity
 * @property int $Month
 * @property int $Year
 */
class InsuranceCard extends Model
{
    public $Nickname;
    public $HolderName;
    public $CardBin;
    public $CardLastFour;
    public $Identity;
    public $Month;
    public $Year;

    public function rules()
    {
        return [
            [['Nickname', 'HolderName', 'CardBin', 'CardLastFour', 'Identity', 'Month', 'Year'], 'required'],
            [['Nickname', 'HolderName', 'CardBin', 'CardLastFour', 'Identity'], 'string'],
            [['Month'], 'integer', 'min' => 1, 'max' => 12],
            [['Year'], 'integer', 'min' => 1000, 'max' => 9999],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Nickname' => 'Card nickname',
            'HolderName' => 'Card holder name',
            'CardBin' => 'Card BIN (first 6–8 digits)',
            'CardLastFour' => 'Card last four digits',
            'Identity' => 'Identity/Tax number',
            'Month' => 'Expiry month',
            'Year' => 'Expiry year',
        ];
    }

    public function toApiArray()
    {
        return [
            'Nickname' => $this->Nickname,
            'HolderName' => $this->HolderName,
            'CardBin' => $this->CardBin,
            'CardLastFour' => $this->CardLastFour,
            'Identity' => $this->Identity,
            'Month' => (int)$this->Month,
            'Year' => (int)$this->Year,
        ];
    }
}
