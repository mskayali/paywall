<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionReconnectRequest model for Paywall API
 *
 * @property string $Id
 */
class ConnectionReconnectRequest extends Model
{
    public $Id;

    public function rules()
    {
        return [
            [['Id'], 'required'],
            [['Id'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Connection ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
        ];
    }
}
