<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class PayoutAccountDetail extends Model
{
    public $AccountExists;
    public $UserIdentity;
    public $Firstname;
    public $Lastname;
    public $PersonalIdentity;
    public $AccountNumber;

    public function rules()
    {
        return [
            [['AccountExists'], 'boolean'],
            [['UserIdentity', 'Firstname', 'Lastname', 'PersonalIdentity', 'AccountNumber'], 'string'],
        ];
    }
}
