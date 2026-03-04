<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionUpdateBody model for Paywall API
 *
 * @property bool $status
 */
class ConnectionUpdateBody extends Model
{
    public $status;

    public function rules()
    {
        return [
            [['status'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'status' => 'Status',
        ];
    }

    public function toApiArray()
    {
        return [
            'status' => (bool)$this->status,
        ];
    }
}
