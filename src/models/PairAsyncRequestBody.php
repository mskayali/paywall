<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncRequestBody model for Paywall API
 *
 * @property string $PairAsyncRequestId
 * @property string $PairCode
 */
class PairAsyncRequestBody extends Model
{
    public $PairAsyncRequestId;
    public $PairCode;

    public function rules()
    {
        return [
            [['PairAsyncRequestId', 'PairCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PairAsyncRequestId' => 'Pair Async Request ID',
            'PairCode' => 'Pair Code',
        ];
    }

    public function toApiArray()
    {
        return [
            'PairAsyncRequestId' => (string)$this->PairAsyncRequestId,
            'PairCode' => (string)$this->PairCode,
        ];
    }
}
