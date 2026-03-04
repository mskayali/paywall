<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairAsyncRequestDeleteBody model for Paywall API
 *
 * @property string $PairRequestId
 */
class PairAsyncRequestDeleteBody extends Model
{
    public $PairRequestId;

    public function rules()
    {
        return [
            [['PairRequestId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PairRequestId' => 'Pair Request ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'PairRequestId' => (string)$this->PairRequestId,
        ];
    }
}
