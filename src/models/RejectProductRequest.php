<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer[] $ProductIds
 */
class RejectProductRequest extends Model
{
    public array $ProductIds = [];

    public function rules(): array
    {
        return [
            [['ProductIds'], 'required'],
            [['ProductIds'], 'each', 'rule' => ['integer']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ProductIds' => 'Product Ids',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductIds' => $this->ProductIds,
        ], static fn($v) => $v !== null);
    }
}
