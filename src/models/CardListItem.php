<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $Name
 * @property string $CardBin
 * @property string $CardLastFour
 * @property string $CardHolderName
 * @property string $CardNumber
 * @property bool $Expired
 * @property int $CardTypeId
 * @property string $CardType
 * @property int $Month
 * @property int $Year
 * @property string $UniqueCode
 * @property CardDetails|null $Details
 */
class CardListItem extends Model
{
    public $Name;
    public $CardBin;
    public $CardLastFour;
    public $CardHolderName;
    public $CardNumber;
    public $Expired;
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
            [['Expired'], 'boolean'],
            [['CardTypeId', 'Month', 'Year'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Name' => 'Card nickname',
            'CardBin' => 'Card BIN',
            'CardLastFour' => 'Card last four digits',
            'CardHolderName' => 'Card holder name',
            'CardNumber' => 'Masked card number',
            'Expired' => 'Is expired?',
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
            'Expired' => $this->Expired,
            'CardTypeId' => $this->CardTypeId,
            'CardType' => $this->CardType,
            'Month' => $this->Month,
            'Year' => $this->Year,
            'UniqueCode' => $this->UniqueCode,
            'Details' => $this->Details ? $this->Details->toApiArray() : null,
        ], fn($v) => $v !== null);
    }
}
