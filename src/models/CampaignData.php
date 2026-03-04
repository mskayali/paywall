<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class CampaignData extends Model
{
    public $CurrencyId;
    public $Amount;
    public $CampaignIndex;
    public $CampaignCode;
    public $CampaignDescription;

    public function rules()
    {
        return [
            [['CurrencyId'], 'integer'],
            [['Amount'], 'number'],
            [['CampaignIndex', 'CampaignCode', 'CampaignDescription'], 'string'],
        ];
    }
}
