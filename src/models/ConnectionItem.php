<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionItem model for Paywall API
 *
 * @property string $Id
 * @property string $Name
 * @property string $DisplayName
 * @property int $EndOfDayId
 * @property bool $IsReporting
 * @property bool $IsAsyncPayment
 * @property bool $IsSocketPayment
 * @property int $BrandId
 * @property int $ProviderId
 * @property int $RegionId
 * @property bool $IsProd
 * @property bool $IsConnected
 */
class ConnectionItem extends Model
{
    public $Id;
    public $Name;
    public $DisplayName;
    public $EndOfDayId;
    public $IsReporting;
    public $IsAsyncPayment;
    public $IsSocketPayment;
    public $BrandId;
    public $ProviderId;
    public $RegionId;
    public $IsProd;
    public $IsConnected;

    public function rules()
    {
        return [
            [['Id', 'Name', 'DisplayName'], 'string'],
            [['EndOfDayId', 'BrandId', 'ProviderId', 'RegionId'], 'integer'],
            [['IsReporting', 'IsAsyncPayment', 'IsSocketPayment', 'IsProd', 'IsConnected'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'Name' => 'Name',
            'DisplayName' => 'Display Name',
            'EndOfDayId' => 'End Of Day ID',
            'IsReporting' => 'Is Reporting',
            'IsAsyncPayment' => 'Is Async Payment',
            'IsSocketPayment' => 'Is Socket Payment',
            'BrandId' => 'Brand ID',
            'ProviderId' => 'Provider ID',
            'RegionId' => 'Region ID',
            'IsProd' => 'Is Production',
            'IsConnected' => 'Is Connected',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
            'Name' => (string)$this->Name,
            'DisplayName' => (string)$this->DisplayName,
            'EndOfDayId' => (int)$this->EndOfDayId,
            'IsReporting' => (bool)$this->IsReporting,
            'IsAsyncPayment' => (bool)$this->IsAsyncPayment,
            'IsSocketPayment' => (bool)$this->IsSocketPayment,
            'BrandId' => (int)$this->BrandId,
            'ProviderId' => (int)$this->ProviderId,
            'RegionId' => (int)$this->RegionId,
            'IsProd' => (bool)$this->IsProd,
            'IsConnected' => (bool)$this->IsConnected,
        ];
    }
}
