<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Region model for Paywall API
 *
 * @property int $Id
 * @property int $Region
 * @property string $Name
 * @property bool $IsActive
 */
class Region extends Model
{
    public $Id;
    public $Region;
    public $Name;
    public $IsActive;

    public function rules()
    {
        return [
            [['Id', 'Region'], 'integer'],
            [['Name'], 'string'],
            [['IsActive'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'Region' => 'Region',
            'Name' => 'Name',
            'IsActive' => 'Is Active',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (int)$this->Id,
            'Region' => (int)$this->Region,
            'Name' => (string)$this->Name,
            'IsActive' => (bool)$this->IsActive,
        ];
    }
}
