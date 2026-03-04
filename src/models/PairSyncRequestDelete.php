<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PairSyncRequestDelete model for Paywall API
 *
 * @property string $PairRequestId
 */
class PairSyncRequestDelete extends Model
{
    public $PairRequestId;

    public function rules()
    {
        return [
            [['PairRequestId'], 'required'],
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
