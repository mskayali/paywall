<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkPaymentQueryResponse extends Model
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
    public $PageNumber;
    public $PageSize;
    public $TotalPages;
    /** @var BulkPaymentQueryPayment[] */
    public $Payments = [];

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [[
                'TotalPaymentCount', 'TotalSuccessPaymentCount',
                'TotalUnsuccessfulPaymentCount', 'TotalUnprocessedPaymentCount',
                'PageNumber', 'PageSize', 'TotalPages'
            ], 'integer'],
            [[
                'TotalPaymentAmount', 'TotalSuccessPaymentAmount',
                'TotalUnsuccessfulPaymentAmount', 'TotalUnprocessedPaymentAmount'
            ], 'number'],
            [['Payments'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);

        if (isset($data['Payments']) && is_array($data['Payments'])) {
            foreach ($data['Payments'] as $p) {
                $m->Payments[] = BulkPaymentQueryPayment::fromApi($p);
            }
        }

        return $m;
    }
}
