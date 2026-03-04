<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $ProductId
 */
class ApprovalReportProduct extends Model
{
    public $ProductId;

    public function rules()
    {
        return [
            [['ProductId'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ProductId' => 'Product Id',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'ProductId' => (int)$this->ProductId,
        ];
    }
}
