<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringUpdateRequest extends Model
{
    public $SubscriptionMerchantCode;
    public SubscriptionType $SubscriptionType;
    public $CurrencyId;
    public $Amount;
    public $CallbackUrl;
    public $HasTrial;
    public $TrialDay;
    public $RecurringPeriodType;
    public $FailAttempt;
    public $FailAttemptPendingHour;
    public $Items;
    public $ApplyForPendingJob;

    public function rules()
    {
        return [
            [['SubscriptionMerchantCode', 'SubscriptionType', 'CurrencyId', 'Amount', 
              'CallbackUrl', 'HasTrial', 'TrialDay', 'RecurringPeriodType',
              'FailAttempt', 'FailAttemptPendingHour', 'Items'], 'required'],
            [['SubscriptionType', 'CurrencyId', 'RecurringPeriodType',
              'FailAttempt', 'FailAttemptPendingHour'], 'integer'],
            [['Amount'], 'number'],
            [['HasTrial', 'ApplyForPendingJob'], 'boolean'],
            [['TrialDay'], 'integer'],
            [['SubscriptionMerchantCode', 'CallbackUrl'], 'string'],
            [['Items'], 'safe'],
        ];
    }

    public function toApiArray()
    {
        return [
            'SubscriptionMerchantCode' => $this->SubscriptionMerchantCode,
            'SubscriptionType'         => $this->SubscriptionType,
            'CurrencyId'               => $this->CurrencyId,
            'Amount'                   => $this->Amount,
            'CallbackUrl'              => $this->CallbackUrl,
            'HasTrial'                 => $this->HasTrial,
            'TrialDay'                 => $this->TrialDay,
            'RecurringPeriodType'      => $this->RecurringPeriodType,
            'FailAttempt'              => $this->FailAttempt,
            'FailAttemptPendingHour'   => $this->FailAttemptPendingHour,
            'Items'                    => $this->Items,
            'ApplyForPendingJob'       => $this->ApplyForPendingJob,
        ];
    }
}
