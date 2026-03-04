<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagItem model for Paywall API
 *
 * @property string $Id
 * @property string $TerminalId
 * @property string $Name
 * @property string $Code
 * @property bool $IsActive
 * @property string $CreatedDate
 * @property string|null $UpdateDate
 */
class TerminalTagItem extends Model
{
    public $Id;
    public $TerminalId;
    public $Name;
    public $Code;
    public $IsActive;
    public $CreatedDate;
    public $UpdateDate;

    public function rules()
    {
        return [
            [['Id', 'TerminalId', 'Name', 'Code', 'CreatedDate', 'UpdateDate'], 'string'],
            [['IsActive'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'TerminalId' => 'Terminal ID',
            'Name' => 'Name',
            'Code' => 'Code',
            'IsActive' => 'Is Active',
            'CreatedDate' => 'Created Date',
            'UpdateDate' => 'Update Date',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
            'TerminalId' => (string)$this->TerminalId,
            'Name' => (string)$this->Name,
            'Code' => (string)$this->Code,
            'IsActive' => (bool)$this->IsActive,
            'CreatedDate' => (string)$this->CreatedDate,
            'UpdateDate' => $this->UpdateDate,
        ];
    }
}
