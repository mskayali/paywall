<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $PaymentId
 * @property boolean $ChangeReflectionDate
 * @property string $ReflectionDate
 */
class PaymentRetryRequest extends Model
{
    public $PaymentId;
    public $ChangeReflectionDate;
    public $ReflectionDate;

    public function rules()
    {
        return [
            [['PaymentId'], 'required'],
            [['PaymentId'], 'integer'],
            [['ChangeReflectionDate'], 'boolean'],
            [['ReflectionDate'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentId' => 'Payment Id',
            'ChangeReflectionDate' => 'Change Reflection Date',
            'ReflectionDate' => 'Reflection Date',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'PaymentId' => (int)$this->PaymentId,
            'ChangeReflectionDate' => $this->ChangeReflectionDate !== null ? (bool)$this->ChangeReflectionDate : null,
            'ReflectionDate' => $this->ReflectionDate,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
