<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * 3D Payment Request Model
 * 
 * @property PaymentDetail $PaymentDetail
 * @property PaymentCard $Card
 * @property Customer $Customer
 * @property Product[]|null $Products
 */
class ThreeDPaymentRequest extends Model
{
    public PaymentDetail $PaymentDetail;
    public PaymentCard $Card;
    public Customer $Customer;
    public $Products = [];

    public function rules()
    {
        return [
            [['PaymentDetail', 'Card', 'Customer'], 'required'],
            [['Products'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PaymentDetail' => 'Payment Details',
            'Card' => 'Card Information',
            'Customer' => 'Customer Information',
            'Products' => 'Product List',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PaymentDetail' => $this->PaymentDetail ? $this->PaymentDetail->toApiArray() : null,
            'Card' => $this->Card ? $this->Card->toApiArray() : null,
            'Customer' => $this->Customer ? $this->Customer->toApiArray() : null,
            'Products' => !empty($this->Products) ? array_map(fn($p) => $p->toApiArray(), $this->Products) : null,
        ], fn($v) => $v !== null);
    }
}