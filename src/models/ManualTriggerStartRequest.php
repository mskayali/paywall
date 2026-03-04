<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property int $CurrencyId
 * @property string $DateFrom
 * @property string $DateTo
 * @property bool|null $TestMode
 * @property bool|null $SkipExistsControl
 */
class ManualTriggerStartRequest extends Model
{
    public $CurrencyId;
    public $DateFrom;
    public $DateTo;
    public $TestMode;
    public $SkipExistsControl;

    public function rules()
    {
        return [
            [['CurrencyId', 'DateFrom', 'DateTo'], 'required'],
            [['CurrencyId'], 'integer'],
            [['DateFrom', 'DateTo'], 'date', 'format' => 'php:Y-m-d'],
            [['TestMode', 'SkipExistsControl'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'CurrencyId' => 'Currency Id',
            'DateFrom' => 'Date From',
            'DateTo' => 'Date To',
            'TestMode' => 'Test Mode',
            'SkipExistsControl' => 'Skip Exists Control',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'CurrencyId' => (int)$this->CurrencyId,
            'DateFrom'   => $this->DateFrom,
            'DateTo'     => $this->DateTo,
            'TestMode'   => $this->TestMode,
            'SkipExistsControl' => $this->SkipExistsControl,
        ], static fn($v) => $v !== null);
    }
}
