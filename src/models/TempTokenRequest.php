<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TempTokenRequest model for Paywall API
 *
 * @property bool $ClientCardSave
 * @property bool $ThreeDSession
 * @property int $ExpiryMin
 */
class TempTokenRequest extends Model
{
    public $ClientCardSave;
    public $ThreeDSession;
    public $ExpiryMin;

    public function rules()
    {
        return [
            [['ClientCardSave', 'ThreeDSession', 'ExpiryMin'], 'required'],
            [['ClientCardSave', 'ThreeDSession'], 'boolean'],
            [['ExpiryMin'], 'integer', 'min' => 0, 'max' => 30],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ClientCardSave' => 'Client Card Save',
            'ThreeDSession' => 'ThreeD Session',
            'ExpiryMin' => 'Expiry Minute',
        ];
    }

    public function toApiArray()
    {
        return [
            'ClientCardSave' => (bool)$this->ClientCardSave,
            'ThreeDSession' => (bool)$this->ThreeDSession,
            'ExpiryMin' => (int)$this->ExpiryMin,
        ];
    }
}
