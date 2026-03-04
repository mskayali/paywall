<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TempCardBody model for Paywall API
 *
 * @property int $TempCardId
 * @property string $CardToken
 * @property string $ExpiryDateTime
 */
class TempCardBody extends Model
{
    public $TempCardId;
    public $CardToken;
    public $ExpiryDateTime;

    public function rules()
    {
        return [
            [['TempCardId'], 'integer'],
            [['CardToken', 'ExpiryDateTime'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TempCardId' => 'Temp Card ID',
            'CardToken' => 'Card Token',
            'ExpiryDateTime' => 'Expiry Date Time',
        ];
    }

    public function toApiArray()
    {
        return [
            'TempCardId' => (int)$this->TempCardId,
            'CardToken' => (string)$this->CardToken,
            'ExpiryDateTime' => (string)$this->ExpiryDateTime,
        ];
    }
}
