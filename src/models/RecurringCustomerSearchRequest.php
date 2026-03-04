<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCustomerSearchRequest extends Model
{
    /** @var string Customer name to search for */
    public $customername;

    public function rules()
    {
        return [
            [['customername'], 'required'],
            [['customername'], 'string', 'max' => 255],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'customername' => $this->customername,
        ];
    }
}
