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
class ManualTriggerRestartBody extends Model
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
            'JobId'   => 'Job Id',
            'DateFrom'=> 'Date From',
            'DateTo'  => 'Date To',
            'Earning' => 'Earning',
            'Count'   => 'Count',
        ];
    }
}
