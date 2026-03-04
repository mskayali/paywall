<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentActivitiesRequest model for Paywall API
 *
 * @property int $pageIndex
 * @property int $pageSize
 * @property string $PaymentRequestId
 */
class PaymentActivitiesRequest extends Model
{
    public $pageIndex;
    public $pageSize;
    public $PaymentRequestId;

    public function rules()
    {
        return [
            [['pageIndex', 'pageSize', 'PaymentRequestId'], 'required'],
            [['pageIndex', 'pageSize'], 'integer'],
            [['PaymentRequestId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'pageIndex' => 'Page Index',
            'pageSize' => 'Page Size',
            'PaymentRequestId' => 'Payment Request Id',
        ];
    }

    public function toApiArray()
    {
        return [
            'pageIndex' => (int)$this->pageIndex,
            'pageSize' => (int)$this->pageSize,
            'PaymentRequestId' => $this->PaymentRequestId,
        ];
    }
}
