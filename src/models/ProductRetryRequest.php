<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 * @property boolean $ChangeReflectionDate
 * @property string|null $ReflectionDate
 * @property boolean|null $ApplyAll
 */
class ProductRetryRequest extends Model
{
    public $ProductId;
    public $ChangeReflectionDate;
    public $ReflectionDate;
    public $ApplyAll;

    public function rules()
    {
        return [
            [['ProductId', 'ChangeReflectionDate'], 'required'],
            [['ProductId'], 'integer'],
            [['ChangeReflectionDate', 'ApplyAll'], 'boolean'],
            [['ReflectionDate'], 'datetime', 'format' => 'php:Y-m-d\TH:i:s', 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
            'ChangeReflectionDate' => 'Change Reflection Date',
            'ReflectionDate' => 'Reflection Date',
            'ApplyAll' => 'Apply All',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'ProductId' => (int)$this->ProductId,
            'ChangeReflectionDate' => (bool)$this->ChangeReflectionDate,
            'ReflectionDate' => $this->ReflectionDate,
            'ApplyAll' => $this->ApplyAll !== null ? (bool)$this->ApplyAll : null,
        ], static fn($value) => $value !== null);
    }
}
