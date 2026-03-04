<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class FileBulkBody extends Model
{
    public $BulkPaymentId;
    public $MerchantUniqueCode;
    public $ProcessedRecords;
    public $TotalRecords;
    public $IsEnqueued;
    public $Message;

    public function rules()
    {
        return [
            [['BulkPaymentId', 'ProcessedRecords', 'TotalRecords'], 'integer'],
            [['IsEnqueued'], 'boolean'],
            [['MerchantUniqueCode', 'Message'], 'string'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
