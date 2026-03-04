<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCard extends Model
{
    public $Id;
    public $Priority;
    public $CardNumber;
    public $ExpiryMonth;
    public $ExpiryYear;
    public $Type;
    public $Kind;
    public $Bank;
    public $Brand;
    public $Family;

    public function rules()
    {
        return [
            [['Id', 'Priority', 'ExpiryMonth', 'ExpiryYear'], 'integer'],
            [['CardNumber', 'Type', 'Kind', 'Bank', 'Brand', 'Family'], 'string'],
        ];
    }
}
