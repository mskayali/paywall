<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PaymentActivityItem model for Paywall API
 *
 * @property string $Id
 * @property int $PaymentTypeId
 * @property string $PaymentTypeName
 * @property int $PaymentStatusId
 * @property string $PaymentStatusName
 * @property string $Date
 */
class PaymentActivityItem extends Model
{
    public $Id;
    public $PaymentTypeId;
    public $PaymentTypeName;
    public $PaymentStatusId;
    public $PaymentStatusName;
    public $Date;

    public function rules()
    {
        return [
            [['Id', 'PaymentTypeName', 'PaymentStatusName', 'Date'], 'string'],
            [['PaymentTypeId', 'PaymentStatusId'], 'integer'],
        ];
    }
}
