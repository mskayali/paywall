<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $Scope
 * @property string $Name
 * @property string $Identity
 * @property string $CardBin
 * @property string $CardLastFour
 * @property string $CardHolderName
 * @property int $CardTypeId
 * @property string $CardType
 * @property int $Month
 * @property int $Year
 * @property string $UniqueCode
 * @property CardDetails|null $Details
 */
class InsuranceCardSaveBody extends Model
{
    public $Scope;
    public $Name;
    public $Identity;
    public $CardBin;
    public $CardLastFour;
    public $CardHolderName;
    public $CardTypeId;
    public $CardType;
    public $Month;
    public $Year;
    public $UniqueCode;
    public $Details;

    public function rules()
    {
        return [
            [['Scope', 'CardTypeId', 'Month', 'Year'], 'integer'],
            [['Name', 'Identity', 'CardBin', 'CardLastFour', 'CardHolderName', 'CardType', 'UniqueCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Scope' => 'Scope',
            'Name' => 'Card nickname',
            'Identity' => 'Masked identity number',
            'CardBin' => 'Card BIN',
            'CardLastFour' => 'Card last four',
            'CardHolderName' => 'Card holder name',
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
            'Scope' => $this->Scope,
            'Name' => $this->Name,
            'Identity' => $this->Identity,
            'CardBin' => $this->CardBin,
            'CardLastFour' => $this->CardLastFour,
            'CardHolderName' => $this->CardHolderName,
            'CardTypeId' => $this->CardTypeId,
            'CardType' => $this->CardType,
            'Month' => $this->Month,
            'Year' => $this->Year,
            'UniqueCode' => $this->UniqueCode,
            'Details' => $this->Details ? $this->Details->toApiArray() : null,
        ], fn($v) => $v !== null);
    }
}
