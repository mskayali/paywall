<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $Name
 * @property string $CardBin
 * @property string $CardLastFour
 * @property string $CardHolderName
 * @property string $CardNumber
 * @property int $CardTypeId
 * @property string $CardType
 * @property int $Month
 * @property int $Year
 * @property string $UniqueCode
 * @property CardDetails|null $Details
 */
class CardSaveBody extends Model
{
    public $Name;
    public $CardBin;
    public $CardLastFour;
    public $CardHolderName;
    public $CardNumber;
    public $CardTypeId;
    public $CardType;
    public $Month;
    public $Year;
    public $UniqueCode;
    public $Details;

    public function rules()
    {
        return [
            [['Name', 'CardBin', 'CardLastFour', 'CardHolderName', 'CardNumber', 'CardType', 'UniqueCode'], 'string'],
            [['CardTypeId', 'Month', 'Year'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Name' => 'Card nickname',
            'CardBin' => 'First 6 digits (BIN)',
            'CardLastFour' => 'Last 4 digits',
            'CardHolderName' => 'Masked holder name',
            'CardNumber' => 'Masked card number',
            'CardTypeId' => 'Card type ID',
            'CardType' => 'Card type',
            'Month' => 'Expiry month',
            'Year' => 'Expiry year',
            'UniqueCode' => 'Unique card code',
            'Details' => 'Card details',
        ];
    }

    public function load($data, $formName = null)
    {
        parent::load($data, $formName);
        if (isset($data['Details']) && is_array($data['Details'])) {
            $this->Details = new CardDetails();
            $this->Details->load($data['Details'], '');
        }
        return true;
    }

    public function toApiArray()
    {
        return array_filter([
            'Name' => $this->Name,
            'CardBin' => $this->CardBin,
            'CardLastFour' => $this->CardLastFour,
            'CardHolderName' => $this->CardHolderName,
            'CardNumber' => $this->CardNumber,
            'CardTypeId' => $this->CardTypeId !== null ? (int)$this->CardTypeId : null,
            'CardType' => $this->CardType,
            'Month' => $this->Month !== null ? (int)$this->Month : null,
            'Year' => $this->Year !== null ? (int)$this->Year : null,
            'UniqueCode' => $this->UniqueCode,
            'Details' => $this->Details ? $this->Details->toApiArray() : null,
        ], fn($v) => $v !== null);
    }
}
