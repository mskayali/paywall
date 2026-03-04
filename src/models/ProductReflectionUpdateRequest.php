<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property string $ReflectionDate
 * @property boolean $ApplyAll
 */
class ProductReflectionUpdateRequest extends Model
{
    public $ProductId;
    public $ReflectionDate;
    public $ApplyAll;

    public function rules()
    {
        return [
            [['ProductId', 'ReflectionDate'], 'required'],
            [['ProductId'], 'integer'],
            [['ReflectionDate'], 'datetime', 'format' => 'php:Y-m-d\TH:i:s'],
            [['ApplyAll'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'ReflectionDate' => 'Reflection Date',
            'ApplyAll' => 'Apply All',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'ReflectionDate' => $this->ReflectionDate,
            'ApplyAll' => $this->ApplyAll !== null ? (bool)$this->ApplyAll : null,
        ], static fn($value) => $value !== null);
    }
}
