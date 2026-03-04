<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionDetailBody model for Paywall API
 *
 * @property string $Id
 * @property string $Name
 * @property string $DisplayName
 * @property int $BrandId
 * @property int $ProviderId
 * @property int $RegionId
 * @property int $EndOfDayId
 * @property bool $IsReporting
 * @property bool $IsAsyncPayment
 * @property bool $IsSocketPayment
 * @property bool $IsConnected
 * @property bool $IsDelete
 * @property bool $IsProd
 * @property array $ServiceParameters
 */
class ConnectionDetailBody extends Model
{
    public $Id;
    public $Name;
    public $DisplayName;
    public $BrandId;
    public $ProviderId;
    public $RegionId;
    public $EndOfDayId;
    public $IsReporting;
    public $IsAsyncPayment;
    public $IsSocketPayment;
    public $IsConnected;
    public $IsDelete;
    public $IsProd;
    public $ServiceParameters = [];

    public function rules()
    {
        return [
            [['Id', 'Name', 'DisplayName'], 'string'],
            [['BrandId', 'ProviderId', 'RegionId', 'EndOfDayId'], 'integer'],
            [['IsReporting', 'IsAsyncPayment', 'IsSocketPayment', 'IsConnected', 'IsDelete', 'IsProd'], 'boolean'],
            [['ServiceParameters'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'Name' => 'Name',
            'DisplayName' => 'Display Name',
            'BrandId' => 'Brand ID',
            'ProviderId' => 'Provider ID',
            'RegionId' => 'Region ID',
            'EndOfDayId' => 'End Of Day ID',
            'IsReporting' => 'Is Reporting',
            'IsAsyncPayment' => 'Is Async Payment',
            'IsSocketPayment' => 'Is Socket Payment',
            'IsConnected' => 'Is Connected',
            'IsDelete' => 'Is Delete',
            'IsProd' => 'Is Production',
            'ServiceParameters' => 'Service Parameters',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
            'Name' => (string)$this->Name,
            'DisplayName' => (string)$this->DisplayName,
            'BrandId' => (int)$this->BrandId,
            'ProviderId' => (int)$this->ProviderId,
            'RegionId' => (int)$this->RegionId,
            'EndOfDayId' => (int)$this->EndOfDayId,
            'IsReporting' => (bool)$this->IsReporting,
            'IsAsyncPayment' => (bool)$this->IsAsyncPayment,
            'IsSocketPayment' => (bool)$this->IsSocketPayment,
            'IsConnected' => (bool)$this->IsConnected,
            'IsDelete' => (bool)$this->IsDelete,
            'IsProd' => (bool)$this->IsProd,
            'ServiceParameters' => $this->ServiceParameters,
        ];
    }
}
