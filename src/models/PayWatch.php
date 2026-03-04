<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PayWatch Model for 3D Payment
 * 
 * @property bool|null $Watch
 * @property int[]|null $PaymentStatus
 * @property int|null $ActionId
 * @property string|null $WebhookAddress
 * @property int|null $WatchMin
 */
class PayWatch extends Model
{
    public $Watch;
    public $PaymentStatus = [];
    public $ActionId;
    public $WebhookAddress;
    public $WatchMin;

    public function rules()
    {
        return [
            [['Watch'], 'boolean'],
            [['PaymentStatus'], 'each', 'rule' => ['integer']],
            [['ActionId', 'WatchMin'], 'integer'],
            [['WatchMin'], 'integer', 'min' => 5, 'max' => 20],
            [['WebhookAddress'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Watch' => 'Enable Watch',
            'PaymentStatus' => 'Payment Status List',
            'ActionId' => 'Action ID',
            'WebhookAddress' => 'Webhook Address',
            'WatchMin' => 'Watch Minutes',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Watch' => $this->Watch !== null ? (bool)$this->Watch : null,
            'PaymentStatus' => !empty($this->PaymentStatus) ? array_map('intval', $this->PaymentStatus) : null,
            'ActionId' => $this->ActionId !== null ? (int)$this->ActionId : null,
            'WebhookAddress' => $this->WebhookAddress,
            'WatchMin' => $this->WatchMin !== null ? (int)$this->WatchMin : null,
        ], fn($v) => $v !== null);
    }
}