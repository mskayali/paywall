<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BatchCancelBody extends Model
{
    public $Result;
    /** @var PaymentCancelResult[] */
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
        $m->Result = $data['Result'] ?? null;
        if (!empty($data['PaymentResults'])) {
            foreach ($data['PaymentResults'] as $row) {
                $m->PaymentResults[] = PaymentCancelResult::fromApi($row);
            }
        }
        return $m;
    }
}
