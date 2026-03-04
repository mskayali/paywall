<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property boolean $ChangeReflectionDate
 * @property string|null $ReflectionDate
 */
class RetryEarningByIdRequest extends Model
{
    public $Id;
    public $ChangeReflectionDate;
    public $ReflectionDate;

    public function rules()
    {
        return [
            [['Id'], 'required'],
            [['Id'], 'integer'],
            [['ChangeReflectionDate'], 'boolean'],
            [['ReflectionDate'], 'datetime', 'format' => 'php:Y-m-d\TH:i:s', 'skipOnEmpty' => true],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Earning Id',
            'ChangeReflectionDate' => 'Change Reflection Date',
            'ReflectionDate' => 'Reflection Date',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'ChangeReflectionDate' => $this->ChangeReflectionDate === null ? null : (bool)$this->ChangeReflectionDate,
            'ReflectionDate' => $this->ReflectionDate ? (string)$this->ReflectionDate : null,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
