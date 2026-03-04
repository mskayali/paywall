<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Payment Information Model
 * 
 * @property int $PaymentId
 * @property int $ActivityId
 * @property string $UniqueCode
 * @property string $MerchantUniqueKey
 */
class PaymentInfo extends Model
{
    public $PaymentId;
    public $ActivityId;
    public $UniqueCode;
    public $MerchantUniqueKey;

    public function rules()
    {
        return [
            [['PaymentId', 'ActivityId'], 'integer'],
            [['UniqueCode', 'MerchantUniqueKey'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment ID',
            'ActivityId' => 'Activity ID',
            'UniqueCode' => 'Unique Code',
            'MerchantUniqueKey' => 'Merchant Unique Key',
        ];
    }

    public function toApiArray()
    {
        return [
            'PaymentId' => (int)$this->PaymentId,
            'ActivityId' => (int)$this->ActivityId,
            'UniqueCode' => (string)$this->UniqueCode,
            'MerchantUniqueKey' => (string)$this->MerchantUniqueKey,
        ];
    }
}