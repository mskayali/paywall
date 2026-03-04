<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class CampaignInquiryRequest extends Model
{
    public $CurrencyId;
    public $Amount;
    public $Card;

    public function rules()
    {
        return [
            [['CurrencyId', 'Amount'], 'required'],
            [['CurrencyId'], 'integer'],
            [['Amount'], 'number'],
            [['Card'], 'safe'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'CurrencyId' => $this->CurrencyId,
            'Amount' => $this->Amount,
            'Card' => $this->Card,
        ];
    }
}
