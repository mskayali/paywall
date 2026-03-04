<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApprovePaymentResult
 *
 * Represents one product in the Success/Fail arrays.
 *
 * @property int $ProductId
 * @property string|null $Reason
 */
class ApprovePaymentResult extends Model
{
    /** @var int */
    public $ProductId;

    /** @var string|null */
    public $Reason;

    public function rules()
    {
        return [
            [['ProductId'], 'integer'],
            [['Reason'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product ID',
            'Reason' => 'Failure Reason',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => $this->ProductId,
            'Reason' => $this->Reason,
        ], static function ($v) {
            return $v !== null;
        });
    }
}
