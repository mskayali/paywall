<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagCreateRequest model for Paywall API
 *
 * @property string $TerminalId
 * @property string $Name
 * @property string $Code
 */
class TerminalTagCreateRequest extends Model
{
    public $TerminalId;
    public $Name;
    public $Code;

    public function rules()
    {
        return [
            [['TerminalId', 'Name', 'Code'], 'required'],
            [['TerminalId', 'Name', 'Code'], 'string'],
            [['Name'], 'string', 'max' => 100],
            [['Code'], 'string', 'max' => 25],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalId' => 'Terminal ID',
            'Name' => 'Tag Name',
            'Code' => 'Tag Code',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalId' => (string)$this->TerminalId,
            'Name' => (string)$this->Name,
            'Code' => (string)$this->Code,
        ];
    }
}
