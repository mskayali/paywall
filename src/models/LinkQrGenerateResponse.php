<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class LinkQrGenerateResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    /** @var LinkQrGenerateBody|null */
    public $Body;

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->ErrorCode = $data['ErrorCode'] ?? null;
        $model->Result    = $data['Result'] ?? null;
        $model->Message   = $data['Message'] ?? null;

        if (!empty($data['Body'])) {
            $model->Body = new LinkQrGenerateBody($data['Body']);
        }

        return $model;
    }
}

class LinkQrGenerateBody extends Model
{
    public $Link;

    public function __construct($config = [])
    {
        parent::__construct($config);
    }
}
