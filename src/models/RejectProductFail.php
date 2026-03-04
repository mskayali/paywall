<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property string $Reason
 */
class RejectProductFail extends Model
{
    public ?int $ProductId = null;
    public ?string $Reason = null;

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
            'Reason' => 'Fail Reason',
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
