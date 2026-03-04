<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BatchRefundResponse extends Model
{
    public $ErrorCodeType;
    public $ErrorMessage;
    public $ErrorCode;
    public $Result;
    public $Message;
    /** @var BatchRefundBody */
    public $Body;

    public function rules()
    {
        return [
            [['ErrorCodeType', 'ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['ErrorMessage', 'Message'], 'string'],
            [['Body'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $m = new self();
        $m->setAttributes($data, false);

        if (isset($data['Body'])) {
            $m->Body = BatchRefundBody::fromApi($data['Body']);
        }

        return $m;
    }
}
