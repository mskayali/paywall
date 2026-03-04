<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class ReconciliationRequest extends Model
{
    public $Date;
    public $TotalCount;
    public $TotalAmount;
    public $SuccessfulCount;
    public $SuccessfulAmount;
    public $UnsuccessfulCount;
    public $UnsuccessfulAmount;
    public $RefundCount;
    public $RefundAmount;
    public $PartialRefundCount;
    public $PartialRefundAmount;
    public $CancelCount;
    public $CancelAmount;

    public function rules()
    {
        return [
            [['Date', 'TotalCount', 'TotalAmount', 'SuccessfulCount', 'SuccessfulAmount',
              'UnsuccessfulCount', 'UnsuccessfulAmount', 'RefundCount', 'RefundAmount',
              'PartialRefundCount', 'PartialRefundAmount', 'CancelCount', 'CancelAmount'], 'required'],
            [['Date'], 'date', 'format' => 'php:Y-m-d'],
            [['TotalCount','SuccessfulCount','UnsuccessfulCount','RefundCount','PartialRefundCount','CancelCount'], 'integer'],
            [['TotalAmount','SuccessfulAmount','UnsuccessfulAmount','RefundAmount','PartialRefundAmount','CancelAmount'], 'number'],
        ];
    }

    public function toApiArray(): array
    {
        return [
            'Date' => $this->Date,
            'TotalCount' => $this->TotalCount,
            'TotalAmount' => $this->TotalAmount,
            'SuccessfulCount' => $this->SuccessfulCount,
            'SuccessfulAmount' => $this->SuccessfulAmount,
            'UnsuccessfulCount' => $this->UnsuccessfulCount,
            'UnsuccessfulAmount' => $this->UnsuccessfulAmount,
            'RefundCount' => $this->RefundCount,
            'RefundAmount' => $this->RefundAmount,
            'PartialRefundCount' => $this->PartialRefundCount,
            'PartialRefundAmount' => $this->PartialRefundAmount,
            'CancelCount' => $this->CancelCount,
            'CancelAmount' => $this->CancelAmount,
        ];
    }
}
