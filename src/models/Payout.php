<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property boolean $DescriptionApply
 * @property string|null $Description
 */
class Payout extends Model
{
    public $DescriptionApply;
    public $Description;

    public function rules()
    {
        return [
            [['DescriptionApply'], 'boolean'],
            [['Description'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'DescriptionApply' => 'Apply Description',
            'Description' => 'Description',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'DescriptionApply' => $this->DescriptionApply !== null ? (bool) $this->DescriptionApply : null,
            'Description' => $this->Description,
        ], function ($value) {
            return $value !== null;
        });
    }
}
