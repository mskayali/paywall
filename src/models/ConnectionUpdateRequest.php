<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionUpdateRequest model for Paywall API
 *
 * @property string $Id
 * @property int $BrandId
 * @property int $ProviderId
 * @property int $RegionId
 * @property int $EndOfDayId
 * @property string|null $DisplayName
 * @property bool $IsProd
 * @property bool $IsReporting
 * @property bool $IsAsyncPayment
 * @property bool $IsSocketPayment
 * @property array $ServiceParameters
 * @property string $Name
 */
class ConnectionUpdateRequest extends Model
{
    public $Id;
    public $BrandId;
    public $ProviderId;
    public $RegionId;
    public $EndOfDayId;
    public $DisplayName;
    public $IsProd;
    public $IsReporting;
    public $IsAsyncPayment;
    public $IsSocketPayment;
    public $ServiceParameters = [];
    public $Name;

    public function rules()
    {
        return [
            [['Id', 'BrandId', 'ProviderId', 'RegionId', 'EndOfDayId', 'IsProd', 'IsReporting', 'IsAsyncPayment', 'IsSocketPayment', 'ServiceParameters', 'Name'], 'required'],
            [['Id', 'DisplayName', 'Name'], 'string'],
            [['DisplayName'], 'string', 'max' => 25],
            [['Name'], 'string', 'max' => 100],
            [['BrandId', 'ProviderId', 'RegionId', 'EndOfDayId'], 'integer'],
            [['IsProd', 'IsReporting', 'IsAsyncPayment', 'IsSocketPayment'], 'boolean'],
            [['ServiceParameters'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Connection ID',
            'BrandId' => 'Brand ID',
            'ProviderId' => 'Provider ID',
            'RegionId' => 'Region ID',
            'EndOfDayId' => 'End Of Day ID',
            'DisplayName' => 'Display Name',
            'IsProd' => 'Is Production',
            'IsReporting' => 'Is Reporting',
            'IsAsyncPayment' => 'Is Async Payment',
            'IsSocketPayment' => 'Is Socket Payment',
            'ServiceParameters' => 'Service Parameters',
            'Name' => 'Connection Name',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
            'BrandId' => (int)$this->BrandId,
            'ProviderId' => (int)$this->ProviderId,
            'RegionId' => (int)$this->RegionId,
            'EndOfDayId' => (int)$this->EndOfDayId,
            'DisplayName' => $this->DisplayName,
            'IsProd' => (bool)$this->IsProd,
            'IsReporting' => (bool)$this->IsReporting,
            'IsAsyncPayment' => (bool)$this->IsAsyncPayment,
            'IsSocketPayment' => (bool)$this->IsSocketPayment,
            'ServiceParameters' => $this->ServiceParameters,
            'Name' => (string)$this->Name,
        ];
    }
}
