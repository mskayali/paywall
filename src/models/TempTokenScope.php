<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TempTokenScope model for Paywall API
 *
 * @property bool $ClientCardSave
 * @property bool $ThreeDSession
 */
class TempTokenScope extends Model
{
    public $ClientCardSave;
    public $ThreeDSession;

    public function rules()
    {
        return [
            [['ClientCardSave', 'ThreeDSession'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'ClientCardSave' => 'Client Card Save',
            'ThreeDSession' => 'ThreeD Session',
        ];
    }

    public function toApiArray()
    {
        return [
            'ClientCardSave' => (bool)$this->ClientCardSave,
            'ThreeDSession' => (bool)$this->ThreeDSession,
        ];
    }
}
