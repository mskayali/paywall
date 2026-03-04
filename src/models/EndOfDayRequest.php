<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class EndOfDayRequest extends Model
{
    public $endofdaydate;

    public function rules()
    {
        return [
            [['endofdaydate'], 'required'],
            [['endofdaydate'], 'date', 'format' => 'php:Y-m-d'],
        ];
    }

    public function toQueryParams(): array
    {
        return [
            'endofdaydate' => $this->endofdaydate,
        ];
    }
}
