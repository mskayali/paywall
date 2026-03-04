<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TerminalItem model for Paywall API
 *
 * @property string $Id
 * @property string $ConnectionId
 * @property int $BrandId
 * @property int $ProviderId
 * @property int $RegionId
 * @property string $ConnectionName
 * @property string|null $SourceId
 * @property string $TerminalId
 * @property string $SerialNo
 * @property string|null $SourceCreatedDate
 * @property string|null $SourceUpdateDate
 * @property string $MerchantId
 */
class TerminalItem extends Model
{
    public $Id;
    public $ConnectionId;
    public $BrandId;
    public $ProviderId;
    public $RegionId;
    public $ConnectionName;
    public $SourceId;
    public $TerminalId;
    public $SerialNo;
    public $SourceCreatedDate;
    public $SourceUpdateDate;
    public $MerchantId;

    public function rules()
    {
        return [
            [['Id', 'ConnectionId', 'ConnectionName', 'TerminalId', 'SerialNo', 'MerchantId'], 'string'],
            [['BrandId', 'ProviderId', 'RegionId'], 'integer'],
            [['SourceId', 'SourceCreatedDate', 'SourceUpdateDate'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'ConnectionId' => 'Connection ID',
            'BrandId' => 'Brand ID',
            'ProviderId' => 'Provider ID',
            'RegionId' => 'Region ID',
            'ConnectionName' => 'Connection Name',
            'SourceId' => 'Source ID',
            'TerminalId' => 'Terminal ID',
            'SerialNo' => 'Serial Number',
            'SourceCreatedDate' => 'Source Created Date',
            'SourceUpdateDate' => 'Source Update Date',
            'MerchantId' => 'Merchant ID',
        ];
    }

    public function toApiArray()
    {
        return [
            'Id' => (string)$this->Id,
            'ConnectionId' => (string)$this->ConnectionId,
            'BrandId' => (int)$this->BrandId,
            'ProviderId' => (int)$this->ProviderId,
            'RegionId' => (int)$this->RegionId,
            'ConnectionName' => (string)$this->ConnectionName,
            'SourceId' => $this->SourceId,
            'TerminalId' => (string)$this->TerminalId,
            'SerialNo' => (string)$this->SerialNo,
            'SourceCreatedDate' => $this->SourceCreatedDate,
            'SourceUpdateDate' => $this->SourceUpdateDate,
            'MerchantId' => (string)$this->MerchantId,
        ];
    }
}
