<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairSyncRequestBody model for Paywall API
 *
 * @property string $PairRequestId
 * @property string $TerminalId
 * @property string $PairCode
 */
class PairSyncRequestBody extends Model
{
    public $PairRequestId;
    public $TerminalId;
    public $PairCode;

    public function rules()
    {
        return [
            [['PairRequestId', 'TerminalId', 'PairCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PairRequestId' => 'Pair Request ID',
            'TerminalId' => 'Terminal ID',
            'PairCode' => 'Pair Code',
        ];
    }

    public function toApiArray()
    {
        return [
            'PairRequestId' => (string)$this->PairRequestId,
            'TerminalId' => (string)$this->TerminalId,
            'PairCode' => (string)$this->PairCode,
        ];
    }
}
