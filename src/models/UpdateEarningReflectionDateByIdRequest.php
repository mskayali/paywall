<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property string $ReflectionDate
 */
class UpdateEarningReflectionDateByIdRequest extends Model
{
    public $Id;
    public $ReflectionDate;

    public function rules()
    {
        return [
            [['Id', 'ReflectionDate'], 'required'],
            [['Id'], 'integer'],
            [['ReflectionDate'], 'datetime', 'format' => 'php:Y-m-d\TH:i:s'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Earning Id',
            'ReflectionDate' => 'Reflection Date',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'ReflectionDate' => (string)$this->ReflectionDate,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
