<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkCancelBody extends Model
{
    public $Result;
    public $BulkPaymentId;
    public $TotalPaymentCount;

    public function rules()
    {
        return [
            [['BulkPaymentId', 'TotalPaymentCount'], 'integer'],
            [['Result'], 'boolean'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
