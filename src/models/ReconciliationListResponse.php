<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class ReconciliationListResponse extends Model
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
        $model->setAttributes($data, false);
        return $model;
    }

    /**
     * ✅ Returns the reconciliation list Data array
     */
    public function getData(): array
    {
        return $this->Body['Data'] ?? [];
    }

    public function getTotalRecord(): int
    {
        return $this->Body['TotalRecord'] ?? 0;
    }
}
