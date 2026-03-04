<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalSyncRequest model for Paywall API
 *
 * @property string $ConnectionId
 */
class TerminalSyncRequest extends Model
{
    public $ConnectionId;

    public function rules()
    {
        return [
            [['ConnectionId'], 'required'],
            [['ConnectionId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ConnectionId' => 'Connection ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'ConnectionId' => (string)$this->ConnectionId,
        ];
    }
}
