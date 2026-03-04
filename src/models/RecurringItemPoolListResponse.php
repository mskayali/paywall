<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringItemPoolListResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    public $Body;

    /** @var RecurringItemPoolListItem[] */
    public $Data = [];

    public function rules()
    {
        return [
            [['ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['Message'], 'string'],
            [['Body', 'Data'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->ErrorCode = $data['ErrorCode'] ?? null;
        $model->Result    = $data['Result'] ?? null;
        $model->Message   = $data['Message'] ?? null;

        if (!empty($data['Body']['Data']) && is_array($data['Body']['Data'])) {
            foreach ($data['Body']['Data'] as $item) {
                $model->Data[] = RecurringItemPoolListItem::fromApi($item);
            }
        }

        $model->Body = $data['Body'] ?? null;

        return $model;
    }
}

class RecurringItemPoolListItem extends Model
{
    public $Id;
    public $Type;
    public $Name;
    public $Amount;
    public $LastChangesDateTime;
    public $ActiveUsedSubscription;

    public function rules()
    {
        return [
            [['Id', 'Type', 'ActiveUsedSubscription'], 'integer'],
            [['Amount'], 'number'],
            [['Name', 'LastChangesDateTime'], 'string'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        foreach ($data as $key => $value) {
            if ($model->hasProperty($key)) {
                $model->$key = $value;
            }
        }
        return $model;
    }
}
