<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string|null $FullName
 * @property string|null $Phone
 * @property string|null $Email
 * @property string|null $Country
 * @property string|null $City
 * @property string|null $Address
 * @property string|null $IdentityNumber
 * @property string|null $TaxNumber
 * @property string|null $CustomerId
 */
class Customer extends Model
{
    public $FullName;
    public $Phone;
    public $Email;
    public $Country;
    public $City;
    public $Address;
    public $IdentityNumber;
    public $TaxNumber;
    public $CustomerId;

    public function rules()
    {
        return [
            [['FullName', 'Phone', 'Email', 'Country', 'City', 'Address', 'IdentityNumber', 'TaxNumber', 'CustomerId'], 'string'],
            ['Email', 'email'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'FullName' => 'Customer full name',
            'Phone' => 'Phone number',
            'Email' => 'Email address',
            'Country' => 'Country',
            'City' => 'City',
            'Address' => 'Address',
            'IdentityNumber' => 'Identity Number',
            'TaxNumber' => 'Tax Number',
            'CustomerId' => 'Customer ID',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'FullName' => $this->FullName,
            'Phone' => $this->Phone,
            'Email' => $this->Email,
            'Country' => $this->Country,
            'City' => $this->City,
            'Address' => $this->Address,
            'IdentityNumber' => $this->IdentityNumber,
            'TaxNumber' => $this->TaxNumber,
            'CustomerId' => $this->CustomerId,
        ], fn($v) => $v !== null);
    }
}
