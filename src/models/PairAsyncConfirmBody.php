<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncConfirmBody model for Paywall API
 *
 * @property string $TerminalPairId
 */
class PairAsyncConfirmBody extends Model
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
