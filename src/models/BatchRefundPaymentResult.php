<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BatchRefundPaymentResult extends Model
{
    public $MerchantUniqueCode;
    public $Status;
    public $Message;
    public $BulkPaymentId;
    public $ErrorMessage;
    public $BulkPaymentJobId;

    public function rules()
    {
        return [
            [['MerchantUniqueCode', 'Message', 'ErrorMessage'], 'string'],
            [['Status', 'BulkPaymentId', 'BulkPaymentJobId'], 'integer'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
