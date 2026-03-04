<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCustomerSearchResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    /** @var RecurringCustomerSearchItem[] */
    public $Body = [];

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

        if (!empty($data['Body']) && is_array($data['Body'])) {
            foreach ($data['Body'] as $item) {
                $model->Body[] = RecurringCustomerSearchItem::fromApi($item);
            }
        }

        return $model;
    }
}

class RecurringCustomerSearchItem extends Model
{
    public $Id;
    public $CustomerName;
    public $CustomerLastname;
    public $CustomerPhone;
    public $CustomerEmail;
    public $CustomerCountry;
    public $CustomerCity;
    public $CustomerAddress;
    public $CustomerIdentity;
    public $LastChangesDateTime;
    public $ActiveUsedSubscription;

    public function rules()
    {
        return [
            [['Id', 'ActiveUsedSubscription'], 'integer'],
            [[
                'CustomerName', 'CustomerLastname', 'CustomerPhone',
                'CustomerEmail', 'CustomerCountry', 'CustomerCity',
                'CustomerAddress', 'CustomerIdentity', 'LastChangesDateTime'
            ], 'safe'],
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
