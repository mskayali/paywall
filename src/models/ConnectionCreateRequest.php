<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * ConnectionCreateRequest model for Paywall API
 *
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
class ConnectionCreateRequest extends Model
{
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
            [['BrandId', 'ProviderId', 'RegionId', 'EndOfDayId', 'IsProd', 'IsReporting', 'IsAsyncPayment', 'IsSocketPayment', 'ServiceParameters', 'Name'], 'required'],
            [['BrandId', 'ProviderId', 'RegionId', 'EndOfDayId'], 'integer'],
            [['IsProd', 'IsReporting', 'IsAsyncPayment', 'IsSocketPayment'], 'boolean'],
            [['DisplayName', 'Name'], 'string'],
            [['DisplayName'], 'string', 'max' => 25],
            [['Name'], 'string', 'max' => 100],
            [['ServiceParameters'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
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
