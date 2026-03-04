<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalConnectivityCheckBody model for Paywall API
 *
 * @property bool $IsSocketConnected
 */
class TerminalConnectivityCheckBody extends Model
{
    public $IsSocketConnected;

    public function rules()
    {
        return [
            [['IsSocketConnected'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'IsSocketConnected' => 'Is Socket Connected',
        ];
    }

    public function toApiArray()
    {
        return [
            'IsSocketConnected' => (bool)$this->IsSocketConnected,
        ];
    }
}
