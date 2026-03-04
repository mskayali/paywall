<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkPaymentCallbackRetryResponse extends Model
{
    public $ErrorCodeType;
    public $ErrorMessage;
    public $ErrorCode;
    public $Result;
    public $Message;
    public $Body;

    public function rules()
    {
        return [
            [['ErrorCodeType', 'ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['Message', 'ErrorMessage'], 'string'],
            [['Body'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);
        return $m;
    }
}
