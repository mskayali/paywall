<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutQueryRequest extends Model
{
    public $merchantuniquecode;

    public function rules()
    {
        return [
            [['merchantuniquecode'], 'required'],
            [['merchantuniquecode'], 'string'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'merchantuniquecode' => $this->merchantuniquecode,
        ];
    }
}
