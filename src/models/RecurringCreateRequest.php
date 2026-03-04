<?php

namespace mskayali\paywall\models;

use yii\base\Model;


class RecurringCreateRequest extends Model
{
    
    public $Card;
    public SubscriptionType $SubscriptionType;
    public $SubscriptionMerchantCode;
    public $CurrencyId;
    public $Amount;
    public $CallbackUrl;
    public $HasTrial;
    public $TrialDay;
    public $PaymentAtCreation;
    public $FirstPaymentDate;
    public $RecurringPeriodType;
    public $RecurringPeriodCount;
    public $FailAttempt;
    public $FailAttemptPendingHour;
    public $Customer;
    public $Items;

    public function rules()
    {
        return [
            [['Card', 'SubscriptionType', 'SubscriptionMerchantCode', 'CurrencyId', 'Amount',
              'HasTrial', 'TrialDay', 'PaymentAtCreation', 'RecurringPeriodType',
              'FailAttempt', 'FailAttemptPendingHour', 'Customer', 'Items'], 'required'],
            [['SubscriptionType', 'CurrencyId', 'RecurringPeriodType', 'RecurringPeriodCount',
              'FailAttempt', 'FailAttemptPendingHour'], 'integer'],
            [['Amount'], 'number'],
            [['HasTrial', 'PaymentAtCreation'], 'boolean'],
            [['FirstPaymentDate'], 'safe'],
            [['SubscriptionMerchantCode', 'CallbackUrl'], 'string'],
            [['Card', 'Customer', 'Items'], 'safe'],
        ];
    }

    public function toApiArray()
    {
        return [
            'Card'                   => $this->Card,
            'SubscriptionType'       => $this->SubscriptionType,
            'SubscriptionMerchantCode'=> $this->SubscriptionMerchantCode,
            'CurrencyId'             => $this->CurrencyId,
            'Amount'                 => $this->Amount,
            'CallbackUrl'            => $this->CallbackUrl,
            'HasTrial'               => $this->HasTrial,
            'TrialDay'               => $this->TrialDay,
            'PaymentAtCreation'      => $this->PaymentAtCreation,
            'FirstPaymentDate'       => $this->FirstPaymentDate,
            'RecurringPeriodType'    => $this->RecurringPeriodType,
            'RecurringPeriodCount'   => $this->RecurringPeriodCount,
            'FailAttempt'            => $this->FailAttempt,
            'FailAttemptPendingHour' => $this->FailAttemptPendingHour,
            'Customer'               => $this->Customer,
            'Items'                  => $this->Items,
        ];
    }
}
