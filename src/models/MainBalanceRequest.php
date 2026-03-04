<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class MainBalanceRequest extends Model
{
    public $currencyid;

    public function rules()
    {
        return [
            [['currencyid'], 'required'],
            [['currencyid'], 'integer'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'currencyid' => $this->currencyid,
        ];
    }
}
