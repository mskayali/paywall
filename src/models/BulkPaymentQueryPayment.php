<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkPaymentQueryPayment extends Model
{
    public $MerchantUniqueCode;
    public $PaymentId;
    public $Amount;
    public $Status;
    public $Scope;
    public $TrackingCode;
    public $PaymentGatewayId;
    public $PaymentGatewayName;
    public $PaymentGatewayProviderId;
    public $PaymentGatewayProviderKey;
    public $PaywallErrorCode;
    public $ProviderErrorCode;
    public $ProviderErrorMessage;
    public $BankErrorCode;
    public $BankErrorMessage;

    public function rules()
    {
        return [
            [['MerchantUniqueCode', 'TrackingCode', 'PaymentGatewayName', 'PaymentGatewayProviderKey',
              'PaywallErrorCode', 'ProviderErrorCode', 'ProviderErrorMessage',
              'BankErrorCode', 'BankErrorMessage'], 'string'],
            [['PaymentId', 'Status', 'Scope', 'PaymentGatewayId', 'PaymentGatewayProviderId'], 'integer'],
            [['Amount'], 'number'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
