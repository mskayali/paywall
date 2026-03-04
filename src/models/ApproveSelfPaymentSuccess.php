<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfPaymentSuccess
 *
 * @property integer $ProductId
 */
class ApproveSelfPaymentSuccess extends Model
{
    public int $ProductId;

    public function rules(): array
    {
        return [
            [['ProductId'], 'required'],
            [['ProductId'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'ProductId' => 'Approved product ID',
        ];
    }

    public function toApiArray(): array
    {
        return [
            'ProductId' => (int)$this->ProductId,
        ];
    }
}
