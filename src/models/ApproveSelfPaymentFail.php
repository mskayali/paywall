<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfPaymentFail
 *
 * @property integer $ProductId
 * @property string $Reason
 */
class ApproveSelfPaymentFail extends Model
{
    public int $ProductId;
    public string $Reason;

    public function rules(): array
    {
        return [
            [['ProductId', 'Reason'], 'required'],
            [['ProductId'], 'integer'],
            [['Reason'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ProductId' => 'Failed product ID',
            'Reason' => 'Failure reason',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'ProductId' => (int)$this->ProductId,
            'Reason' => (string)$this->Reason,
        ];
    }
}
