<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCardQueryRequest extends Model
{
    public $subscriptionid;

    public function rules()
    {
        return [
            [['subscriptionid'], 'required'],
            [['subscriptionid'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'subscriptionid' => $this->subscriptionid,
        ];
    }
}
