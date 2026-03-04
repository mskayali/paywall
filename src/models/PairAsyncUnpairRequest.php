<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncUnpairRequest model for Paywall API
 *
 * @property string $TerminalTagCode
 */
class PairAsyncUnpairRequest extends Model
{
    public $TerminalTagCode;

    public function rules()
    {
        return [
            [['TerminalTagCode'], 'required'],
            [['TerminalTagCode'], 'string', 'max' => 25],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalTagCode' => 'Terminal Tag Code',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalTagCode' => (string)$this->TerminalTagCode,
        ];
    }
}
