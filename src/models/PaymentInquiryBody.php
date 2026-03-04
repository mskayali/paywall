<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentInquiryBody model for Paywall API
 *
 * @property string $PaymentRequestId
 * @property string $PaymentRequestActivityId
 * @property string $TerminalId
 * @property string $MerchantUniqueCode
 * @property string $DisplayCode
 * @property string $CallbackAddress
 * @property float $Amount
 * @property int $PaymentChannelId
 * @property string $PaymentChannel
 * @property int $CurrencyId
 * @property string $Currency
 * @property string $IP
 * @property int $PaymentTypeId
 * @property string $PaymentType
 * @property int $PaymentStatusId
 * @property string $PaymentStatus
 * @property string $CreatedDate
 * @property string|null $ModifiedDate
 */
class PaymentInquiryBody extends Model
{
    public $PaymentRequestId;
    public $PaymentRequestActivityId;
    public $TerminalId;
    public $MerchantUniqueCode;
    public $DisplayCode;
    public $CallbackAddress;
    public $Amount;
    public $PaymentChannelId;
    public $PaymentChannel;
    public $CurrencyId;
    public $Currency;
    public $IP;
    public $PaymentTypeId;
    public $PaymentType;
    public $PaymentStatusId;
    public $PaymentStatus;
    public $CreatedDate;
    public $ModifiedDate;

    public function rules()
    {
        return [
            [['PaymentRequestId', 'PaymentRequestActivityId', 'TerminalId', 'MerchantUniqueCode', 'DisplayCode', 'CallbackAddress', 'PaymentChannel', 'Currency', 'IP', 'PaymentType', 'PaymentStatus', 'CreatedDate', 'ModifiedDate'], 'string'],
            [['Amount'], 'number'],
            [['PaymentChannelId', 'CurrencyId', 'PaymentTypeId', 'PaymentStatusId'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentRequestId' => 'Payment Request ID',
            'PaymentRequestActivityId' => 'Payment Request Activity ID',
            'TerminalId' => 'Terminal ID',
            'MerchantUniqueCode' => 'Merchant Unique Code',
            'DisplayCode' => 'Display Code',
            'CallbackAddress' => 'Callback Address',
            'Amount' => 'Amount',
            'PaymentChannelId' => 'Payment Channel ID',
            'PaymentChannel' => 'Payment Channel',
            'CurrencyId' => 'Currency ID',
            'Currency' => 'Currency',
            'IP' => 'IP Address',
            'PaymentTypeId' => 'Payment Type ID',
            'PaymentType' => 'Payment Type',
            'PaymentStatusId' => 'Payment Status ID',
            'PaymentStatus' => 'Payment Status',
            'CreatedDate' => 'Created Date',
            'ModifiedDate' => 'Modified Date',
        ];
    }

    public function toApiArray()
    {
        return [
            'PaymentRequestId' => (string)$this->PaymentRequestId,
            'PaymentRequestActivityId' => (string)$this->PaymentRequestActivityId,
            'TerminalId' => (string)$this->TerminalId,
            'MerchantUniqueCode' => (string)$this->MerchantUniqueCode,
            'DisplayCode' => (string)$this->DisplayCode,
            'CallbackAddress' => (string)$this->CallbackAddress,
            'Amount' => (float)$this->Amount,
            'PaymentChannelId' => (int)$this->PaymentChannelId,
            'PaymentChannel' => (string)$this->PaymentChannel,
            'CurrencyId' => (int)$this->CurrencyId,
            'Currency' => (string)$this->Currency,
            'IP' => (string)$this->IP,
            'PaymentTypeId' => (int)$this->PaymentTypeId,
            'PaymentType' => (string)$this->PaymentType,
            'PaymentStatusId' => (int)$this->PaymentStatusId,
            'PaymentStatus' => (string)$this->PaymentStatus,
            'CreatedDate' => (string)$this->CreatedDate,
            'ModifiedDate' => $this->ModifiedDate,
        ];
    }
}
