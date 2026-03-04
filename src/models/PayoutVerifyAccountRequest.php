<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutVerifyAccountRequest extends Model
{
    public $providerkey;
    public $currencyid;
    public $identity;

    public function rules()
    {
        return [
            [['providerkey', 'currencyid', 'identity'], 'required'],
            [['providerkey', 'identity'], 'string'],
            [['currencyid'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'providerkey' => $this->providerkey,
            'currencyid'  => $this->currencyid,
            'identity'    => $this->identity,
        ];
    }
}
