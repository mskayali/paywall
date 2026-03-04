<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class BulkCancelResponse extends Model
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
            [['ErrorCode', 'ErrorCodeType'], 'integer'],
            [['Result'], 'boolean'],
            [['ErrorMessage', 'Message'], 'string'],
            [['Body'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->setAttributes($data, false);
        return $model;
    }
}
