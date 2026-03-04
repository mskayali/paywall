<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BatchCancelResponse extends Model
{
    public $ErrorCodeType;
    public $ErrorMessage;
    public $ErrorCode;
    public $Result;
    public $Message;
    /** @var BatchCancelBody */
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
            $m->Body = BatchCancelBody::fromApi($data['Body']);
        }
        return $m;
    }
}
