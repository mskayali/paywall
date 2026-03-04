<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PayWatchJob Model for PayWatchMultiple
 * 
 * @property int[]|null $PaymentStatus
 * @property int|null $ActionId
 * @property string|null $WebhookAddress
 * @property int|null $WatchMin
 */
class PayWatchJob extends Model
{
    public $PaymentStatus = [];
    public $ActionId;
    public $WebhookAddress;
    public $WatchMin;

    public function rules()
    {
        return [
            [['PaymentStatus'], 'each', 'rule' => ['integer']],
            [['ActionId', 'WatchMin'], 'integer'],
            [['WatchMin'], 'integer', 'min' => 2, 'max' => 20],
            [['WebhookAddress'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentStatus' => 'Payment Status List',
            'ActionId' => 'Action ID',
            'WebhookAddress' => 'Webhook Address',
            'WatchMin' => 'Watch Minutes',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PaymentStatus' => !empty($this->PaymentStatus) ? array_map('intval', $this->PaymentStatus) : null,
            'ActionId' => $this->ActionId !== null ? (int)$this->ActionId : null,
            'WebhookAddress' => $this->WebhookAddress,
            'WatchMin' => $this->WatchMin !== null ? (int)$this->WatchMin : null,
        ], fn($v) => $v !== null);
    }
}