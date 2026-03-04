<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property string $JobId
 */
class ManualTriggerRestartRequest extends Model
{
    public $JobId;

    public function rules()
    {
        return [
            [['JobId'], 'required'],
            [['JobId'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'JobId' => 'Job Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'JobId' => (string)$this->JobId,
        ], function ($v) {
            return $v !== null;
        });
    }
}
