<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class StormCustomer extends Model
{
    public $FullName;
    public $Phone;
    public $Email;
    public $Country;
    public $City;
    public $Address;
    public $IdentityNumber;
    public $TaxNumber;

    public function rules()
    {
        return [
            [['FullName', 'Phone', 'Email', 'Country', 'City'], 'required'],
            [['FullName', 'Phone', 'Email', 'Country', 'City', 'Address', 'IdentityNumber', 'TaxNumber'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'FullName' => $this->FullName,
            'Phone' => $this->Phone,
            'Email' => $this->Email,
            'Country' => $this->Country,
            'City' => $this->City,
            'Address' => $this->Address,
            'IdentityNumber' => $this->IdentityNumber,
            'TaxNumber' => $this->TaxNumber,
        ];
    }
}
