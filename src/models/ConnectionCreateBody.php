<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionCreateBody model for Paywall API
 *
 * @property bool $status
 */
class ConnectionCreateBody extends Model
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
