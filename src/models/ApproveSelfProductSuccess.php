<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApproveSelfProductSuccess
 *
 * @property integer $ProductId
 */
class ApproveSelfProductSuccess extends Model
{
    public int $ProductId;

    public function rules(): array
    {
        return [
            [['ProductId'], 'integer'],
        ];
    }

    public function attributeLabels(): array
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
