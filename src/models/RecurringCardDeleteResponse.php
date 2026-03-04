<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCardDeleteResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    public $Body;

    public function rules()
    {
        return [
            [['ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['Message'], 'string'],
            [['Body'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->ErrorCode = $data['ErrorCode'] ?? null;
        $model->Result    = $data['Result'] ?? null;
        $model->Message   = $data['Message'] ?? null;
        $model->Body      = $data['Body'] ?? null;

        return $model;
    }
}
