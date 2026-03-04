<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 */
class RejectProductSuccess extends Model
{
    public ?int $ProductId = null;

    public function rules(): array
    {
        return [
            [['ProductId'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ProductId' => 'Product Id',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'ProductId' => (int)$this->ProductId,
        ];
    }
}
