<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkPaymentSummaryResponse extends Model
{
    public $Result;
    public $TotalPaymentCount;
    public $TotalPaymentAmount;
    public $TotalSuccessPaymentCount;
    public $TotalSuccessPaymentAmount;
    public $TotalUnsuccessfulPaymentCount;
    public $TotalUnsuccessfulPaymentAmount;
    public $TotalUnprocessedPaymentCount;
    public $TotalUnprocessedPaymentAmount;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [[
                'TotalPaymentCount',
                'TotalSuccessPaymentCount',
                'TotalUnsuccessfulPaymentCount',
                'TotalUnprocessedPaymentCount',
            ], 'integer'],
            [[
                'TotalPaymentAmount',
                'TotalSuccessPaymentAmount',
                'TotalUnsuccessfulPaymentAmount',
                'TotalUnprocessedPaymentAmount',
            ], 'number'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
