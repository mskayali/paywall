<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class TsunamiBody extends Model
{
    public $BulkPaymentId;
    public $BatchSize;
    public $BatchCount;
    public $ProcessedBatchCount;
    public $NotProcessedBatchCount;
    public $MerchantUniqueCode;

    public function rules()
    {
        return [
            [['BulkPaymentId', 'BatchSize', 'BatchCount', 'ProcessedBatchCount', 'NotProcessedBatchCount'], 'integer'],
            [['MerchantUniqueCode'], 'string'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->setAttributes($data, false);
        return $model;
    }
}
