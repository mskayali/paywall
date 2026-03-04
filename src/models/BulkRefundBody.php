<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkRefundBody extends Model
{
    public $Result;
    public $BulkPaymentId;
    public $TotalPaymentCount;

    public function rules()
    {
        return [
            [['Result'], 'boolean'],
            [['BulkPaymentId', 'TotalPaymentCount'], 'integer'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
