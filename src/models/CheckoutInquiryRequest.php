<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $id
 */
class CheckoutInquiryRequest extends Model
{
    public $id;

    public function rules()
    {
        return [
            [['id'], 'required'],
            [['id'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'Checkout page ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'id' => (int)$this->id,
        ];
    }
}
