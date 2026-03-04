<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringPaymentQueryResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;

    public $SubscriptionId;
    public $SubscriptionStatusType;
    public $PaymentSuccess;
    public $SubscriptionMerchantCode;
    public $Payment;

    public function rules()
    {
        return [
            [['ErrorCode'], 'integer'],
            [['Result', 'PaymentSuccess'], 'boolean'],
            [['Message', 'SubscriptionMerchantCode'], 'string'],
            [['SubscriptionId', 'SubscriptionStatusType'], 'integer'],
            [['Payment'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->ErrorCode = $data['ErrorCode'] ?? null;
        $model->Result    = $data['Result'] ?? null;
        $model->Message   = $data['Message'] ?? null;

        if (isset($data['Body'])) {
            $model->SubscriptionId           = $data['Body']['SubscriptionId'] ?? null;
            $model->SubscriptionStatusType   = $data['Body']['SubscriptionStatusType'] ?? null;
            $model->PaymentSuccess           = $data['Body']['PaymentSuccess'] ?? null;
            $model->SubscriptionMerchantCode = $data['Body']['SubscriptionMerchantCode'] ?? null;

            if (isset($data['Body']['Payment'])) {
                $model->Payment = RecurringPayment::fromArray($data['Body']['Payment']);
            }
        }

        return $model;
    }
}
