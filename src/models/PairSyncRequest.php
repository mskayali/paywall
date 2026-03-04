<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairSyncRequest model for Paywall API
 *
 * @property string|null $TerminalId
 * @property string|null $TerminalTagCode
 */
class PairSyncRequest extends Model
{
    public $TerminalId;
    public $TerminalTagCode;

    public function rules()
    {
        return [
            [['TerminalId', 'TerminalTagCode'], 'safe'],
            [['TerminalTagCode'], 'string', 'max' => 25],
            [['TerminalId'], 'string'],
            // En az bir parametre zorunlu
            [['TerminalId'], 'required', 'when' => fn($model) => empty($model->TerminalTagCode), 'whenClient' => "function (attribute, value) { return !$('#pairsyncrequest-terminaltagcode').val(); }"],
            [['TerminalTagCode'], 'required', 'when' => fn($model) => empty($model->TerminalId), 'whenClient' => "function (attribute, value) { return !$('#pairsyncrequest-terminalid').val(); }"],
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
        return array_filter([
            'TerminalId' => $this->TerminalId,
            'TerminalTagCode' => $this->TerminalTagCode,
        ]);
    }
}
