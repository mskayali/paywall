<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BatchRefundBody extends Model
{
    public $Result;
    /** @var BatchRefundPaymentResult[] */
    public $PaymentResults = [];

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [['PaymentResults'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->Result = $data['Result'] ?? false;

        if (isset($data['PaymentResults']) && is_array($data['PaymentResults'])) {
            foreach ($data['PaymentResults'] as $pr) {
                $m->PaymentResults[] = BatchRefundPaymentResult::fromApi($pr);
            }
        }

        return $m;
    }
}
