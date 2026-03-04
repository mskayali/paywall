<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class RejectProductFailItem
 *
 * @property integer $ProductId
 * @property string $Reason
 */
class RejectProductFailItem extends Model
{
    public $ProductId;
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
            'ProductId' => 'Product Id',
            'Reason' => 'Failure Reason',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'Reason' => $this->Reason,
        ], function ($value) {
            return $value !== null;
        });
    }
}
