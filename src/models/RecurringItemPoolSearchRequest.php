<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringItemPoolSearchRequest extends Model
{
    public $itemname;

    public function rules()
    {
        return [
            [['itemname'], 'required'],
            [['itemname'], 'string', 'max' => 255],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'itemname' => $this->itemname,
        ];
    }
}
