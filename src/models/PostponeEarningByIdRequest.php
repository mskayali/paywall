<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $Id
 * @property integer $Day
 */
class PostponeEarningByIdRequest extends Model
{
    public $Id;
    public $Day;

    public function rules()
    {
        return [
            [['Id', 'Day'], 'required'],
            [['Id', 'Day'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Id' => 'Earning Id',
            'Day' => 'Postpone Day Count',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'Id' => (int)$this->Id,
            'Day' => (int)$this->Day,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
