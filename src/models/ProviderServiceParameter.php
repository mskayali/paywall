<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ProviderServiceParameter model for Paywall API
 *
 * @property string $Name
 * @property string $Type
 * @property int $GroupType
 * @property string $Desciption
 * @property string $Length
 * @property bool $IsRequired
 * @property string|null $Value
 */
class ProviderServiceParameter extends Model
{
    public $Name;
    public $Type;
    public $GroupType;
    public $Desciption;
    public $Length;
    public $IsRequired;
    public $Value;

    public function rules()
    {
        return [
            [['Name', 'Type', 'Desciption', 'Length'], 'string'],
            [['GroupType'], 'integer'],
            [['IsRequired'], 'boolean'],
            [['Value'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Name' => 'Name',
            'Type' => 'Type',
            'GroupType' => 'Group Type',
            'Desciption' => 'Description',
            'Length' => 'Length',
            'IsRequired' => 'Is Required',
            'Value' => 'Value',
        ];
    }

    public function toApiArray()
    {
        return [
            'Name' => (string)$this->Name,
            'Type' => (string)$this->Type,
            'GroupType' => (int)$this->GroupType,
            'Desciption' => (string)$this->Desciption,
            'Length' => (string)$this->Length,
            'IsRequired' => (bool)$this->IsRequired,
            'Value' => $this->Value,
        ];
    }
}
