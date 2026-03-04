<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Brand model for Paywall API
 *
 * @property int $Id
 * @property int $Brand
 * @property string $Name
 * @property bool $IsActive
 */
class Brand extends Model
{
    public $Id;
    public $Brand;
    public $Name;
    public $IsActive;

    public function rules()
    {
        return [
            [['Id', 'Brand'], 'integer'],
            [['Name'], 'string'],
            [['IsActive'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'Brand' => 'Brand',
            'Name' => 'Name',
            'IsActive' => 'Is Active',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (int)$this->Id,
            'Brand' => (int)$this->Brand,
            'Name' => (string)$this->Name,
            'IsActive' => (bool)$this->IsActive,
        ];
    }
}
