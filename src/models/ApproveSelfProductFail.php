<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfProductFail
 *
 * @property integer $ProductId
 * @property string $Reason
 */
class ApproveSelfProductFail extends Model
{
    public int $ProductId;
    public string $Reason;

    public function rules(): array
    {
        return [
            [['ProductId'], 'integer'],
            [['Reason'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ProductId' => 'Product Id',
            'Reason' => 'Failure Reason',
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
