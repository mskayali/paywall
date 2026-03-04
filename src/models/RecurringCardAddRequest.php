<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCardAddRequest extends Model
{
    public $SubscriptionId;
    public $UniqueCode;

    public function rules()
    {
        return [
            [['SubscriptionId', 'UniqueCode'], 'required'],
            [['SubscriptionId'], 'integer'],
            [['UniqueCode'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'SubscriptionId' => $this->SubscriptionId,
            'UniqueCode'     => $this->UniqueCode,
        ];
    }
}
