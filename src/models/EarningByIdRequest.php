<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property integer $earningid
 */
class EarningByIdRequest extends Model
{
    public $earningid;

    public function rules()
    {
        return [
            [['earningid'], 'required'],
            [['earningid'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'earningid' => 'Earning Id',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'earningid' => (int)$this->earningid,
        ], static function ($value) {
            return $value !== null;
        });
    }
}
