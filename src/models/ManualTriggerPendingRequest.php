<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $datefrom
 * @property string $dateto
 * @property integer $currencyid
 */
class ManualTriggerPendingRequest extends Model
{
    public $datefrom;
    public $dateto;
    public $currencyid;

    public function rules()
    {
        return [
            [['datefrom', 'dateto', 'currencyid'], 'required'],
            [['datefrom', 'dateto'], 'date', 'format' => 'php:Y-m-d'],
            [['currencyid'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'datefrom' => 'Date From',
            'dateto' => 'Date To',
            'currencyid' => 'Currency Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'datefrom'   => $this->datefrom,
            'dateto'     => $this->dateto,
            'currencyid' => (int)$this->currencyid,
        ], static fn($v) => $v !== null);
    }
}
