<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $Nickname
 * @property string $HolderName
 * @property string $Number
 * @property int $Month
 * @property int $Year
 */
class Card extends Model
{
    public $Nickname;
    public $HolderName;
    public $Number;
    public $Month;
    public $Year;

    public function rules()
    {
        return [
            [['Nickname', 'HolderName', 'Number', 'Month', 'Year'], 'required'],
            [['Nickname', 'HolderName', 'Number'], 'string'],
            [['Month'], 'integer', 'min' => 1, 'max' => 12],
            [['Year'], 'integer', 'min' => 1000, 'max' => 9999],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Nickname' => 'Card nickname',
            'HolderName' => 'Card holder name',
            'Number' => 'Card number',
            'Month' => 'Expiry month',
            'Year' => 'Expiry year',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Nickname' => $this->Nickname,
            'HolderName' => $this->HolderName,
            'Number' => $this->Number,
            'Month' => (int)$this->Month,
            'Year' => (int)$this->Year,
        ], fn($v) => $v !== null);
    }
}
