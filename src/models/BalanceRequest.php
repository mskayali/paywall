<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BalanceRequest extends Model
{
    public $payoutconnectionid;

    public function rules()
    {
        return [
            [['payoutconnectionid'], 'required'],
            [['payoutconnectionid'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'payoutconnectionid' => $this->payoutconnectionid,
        ];
    }
}
