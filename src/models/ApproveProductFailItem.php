<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property string $Reason
 */
class ApproveProductFailItem extends Model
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
        return [
            'ProductId' => (int) $this->ProductId,
            'Reason' => $this->Reason,
        ];
    }
}
