<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $JobId
 * @property string $DateFrom
 * @property string $DateTo
 * @property float $Earning
 * @property int $Count
 */
class ManualTriggerStartBody extends Model
{
    public $JobId;
    public $DateFrom;
    public $DateTo;
    public $Earning;
    public $Count;

    public function rules()
    {
        return [
            [['JobId'], 'string'],
            [['DateFrom', 'DateTo'], 'safe'],
            [['Earning'], 'number'],
            [['Count'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'JobId'    => 'Job Id',
            'DateFrom' => 'Date From',
            'DateTo'   => 'Date To',
            'Earning'  => 'Earning',
            'Count'    => 'Count',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'JobId'    => $this->JobId,
            'DateFrom' => $this->DateFrom,
            'DateTo'   => $this->DateTo,
            'Earning'  => (float)$this->Earning,
            'Count'    => (int)$this->Count,
        ], static fn($v) => $v !== null);
    }
}
