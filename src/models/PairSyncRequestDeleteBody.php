<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairSyncRequestDeleteBody model for Paywall API
 *
 * @property bool $Status
 */
class PairSyncRequestDeleteBody extends Model
{
    public $Status;

    public function rules()
    {
        return [
            [['Status'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Status' => 'Status',
        ];
    }

    public function toApiArray()
    {
        return [
            'Status' => (bool)$this->Status,
        ];
    }
}
