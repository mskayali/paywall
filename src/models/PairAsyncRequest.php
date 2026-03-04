<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncRequest model for Paywall API
 *
 * @property string|null $TerminalId
 * @property string|null $TerminalTagCode
 */
class PairAsyncRequest extends Model
{
    public $TerminalId;
    public $TerminalTagCode;

    public function rules()
    {
        return [
            [['TerminalId', 'TerminalTagCode'], 'string'],
            // At least one must be filled
            [['TerminalId'], 'required', 'when' => fn($model) => empty($model->TerminalTagCode)],
            [['TerminalTagCode'], 'required', 'when' => fn($model) => empty($model->TerminalId)],
            [['TerminalTagCode'], 'string', 'max' => 25],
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
        $data = [];
        if ($this->TerminalId) {
            $data['TerminalId'] = (string)$this->TerminalId;
        }
        if ($this->TerminalTagCode) {
            $data['TerminalTagCode'] = (string)$this->TerminalTagCode;
        }
        return $data;
    }
}
