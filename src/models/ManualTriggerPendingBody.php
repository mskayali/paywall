<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $DateFrom
 * @property string $DateTo
 * @property float $Earning
 * @property int $Count
 */
class ManualTriggerPendingBody extends Model
{
    public $DateFrom;
    public $DateTo;
    public $Earning;
    public $Count;

    public function rules()
    {
        return [
            [['DateFrom', 'DateTo'], 'safe'],
            [['Earning'], 'number'],
            [['Count'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'DateFrom' => 'Date From',
            'DateTo'   => 'Date To',
            'Earning'  => 'Total Earning',
            'Count'    => 'Total Pending Count',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'DateFrom' => $this->DateFrom,
            'DateTo'   => $this->DateTo,
            'Earning'  => (float)$this->Earning,
            'Count'    => (int)$this->Count,
        ], static fn($v) => $v !== null);
    }
}
