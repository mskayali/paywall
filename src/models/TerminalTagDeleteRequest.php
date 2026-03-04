<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalTagDeleteRequest model for Paywall API
 *
 * @property string $TerminalTagId
 */
class TerminalTagDeleteRequest extends Model
{
    public $TerminalTagId;

    public function rules()
    {
        return [
            [['TerminalTagId'], 'required'],
            [['TerminalTagId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalTagId' => 'Terminal Tag ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalTagId' => (string)$this->TerminalTagId,
        ];
    }
}
