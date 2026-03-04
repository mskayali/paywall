<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $paymentid
 */
class ProductListRequest extends Model
{
    public $paymentid;

    public function rules()
    {
        return [
            [['paymentid'], 'required'],
            [['paymentid'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'paymentid' => 'Payment Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'paymentid' => (int)$this->paymentid,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
