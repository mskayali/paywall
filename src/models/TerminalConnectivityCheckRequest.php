<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalConnectivityCheckRequest model for Paywall API
 *
 * @property string $TerminalId
 * @property string|null $TerminalTagCode
 */
class TerminalConnectivityCheckRequest extends Model
{
    public $TerminalId;
    public $TerminalTagCode;

    public function rules()
    {
        return [
            [['TerminalId'], 'required'],
            [['TerminalId', 'TerminalTagCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalId' => 'Terminal ID',
            'TerminalTagCode' => 'Terminal Tag Code',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalId' => (string)$this->TerminalId,
            'TerminalTagCode' => (string)$this->TerminalTagCode,
        ];
    }
}
