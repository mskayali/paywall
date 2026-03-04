<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairSyncUnpairBody model for Paywall API
 *
 * @property string $TerminalPairId
 */
class PairSyncUnpairBody extends Model
{
    public $TerminalPairId;

    public function rules()
    {
        return [
            [['TerminalPairId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TerminalPairId' => 'Terminal Pair ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'TerminalPairId' => (string)$this->TerminalPairId,
        ];
    }
}
