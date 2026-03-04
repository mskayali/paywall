<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalSyncBody model for Paywall API
 *
 * @property bool $Result
 */
class TerminalSyncBody extends Model
{
    public $Result;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Result' => 'Result',
        ];
    }

    public function toApiArray()
    {
        return [
            'Result' => (bool)$this->Result,
        ];
    }
}
