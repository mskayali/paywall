<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncRequestDelete model for Paywall API
 *
 * @property string $PairAsyncRequestId
 */
class PairAsyncRequestDelete extends Model
{
    public $PairAsyncRequestId;

    public function rules()
    {
        return [
            [['PairAsyncRequestId'], 'required'],
            [['PairAsyncRequestId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PairAsyncRequestId' => 'Pair Async Request ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'PairAsyncRequestId' => (string)$this->PairAsyncRequestId,
        ];
    }
}
