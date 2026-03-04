<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagUpdateRequest model for Paywall API
 *
 * @property string $TerminalTagId
 * @property string $Name
 * @property string $Code
 * @property bool $IsActive
 */
class TerminalTagUpdateRequest extends Model
{
    public $TerminalTagId;
    public $Name;
    public $Code;
    public $IsActive;

    public function rules()
    {
        return [
            [['TerminalTagId', 'Name', 'Code'], 'required'],
            [['TerminalTagId', 'Name', 'Code'], 'string'],
            [['Name'], 'string', 'max' => 100],
            [['Code'], 'string', 'max' => 25],
            [['IsActive'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalTagId' => 'Terminal Tag ID',
            'Name' => 'Tag Name',
            'Code' => 'Tag Code',
            'IsActive' => 'Is Active',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalTagId' => (string)$this->TerminalTagId,
            'Name' => (string)$this->Name,
            'Code' => (string)$this->Code,
            'IsActive' => (bool)$this->IsActive,
        ];
    }
}
