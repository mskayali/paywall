<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $productid
 */
class ProductEarningReportRequest extends Model
{
    public $productid;

    public function rules()
    {
        return [
            [['productid'], 'required'],
            [['productid'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'productid' => 'Product Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'productid' => (int)$this->productid,
        ], static fn($value) => $value !== null);
    }
}
