<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * PayWatchMultiple Model for 3D Payment
 * 
 * @property bool|null $Watch
 * @property PayWatchJob[]|null $Jobs
 */
class PayWatchMultiple extends Model
{
    public $Watch;
    public $Jobs = [];

    public function rules()
    {
        return [
            [['Watch'], 'boolean'],
            [['Jobs'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Watch' => 'Enable Multiple Watch',
            'Jobs' => 'Watch Jobs',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Watch' => $this->Watch !== null ? (bool)$this->Watch : null,
            'Jobs' => !empty($this->Jobs) ? array_map(fn($j) => $j->toApiArray(), $this->Jobs) : null,
        ], fn($v) => $v !== null);
    }
}