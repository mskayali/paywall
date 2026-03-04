<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class ReconciliationInquiryRequest extends Model
{
    public $reconciliationdate;

    public function rules()
    {
        return [
            [['reconciliationdate'], 'required'],
            [['reconciliationdate'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function toQueryParams(): array
    {
        return [
            'reconciliationdate' => $this->reconciliationdate,
        ];
    }
}
