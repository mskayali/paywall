<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Class ApprovePaymentPayout
 *
 * Nested payout model for ApprovePaymentRequest.
 *
 * @property bool $DescriptionApply
 * @property string|null $Description
 */
class ApprovePaymentPayout extends Model
{
    /** @var bool */
    public $DescriptionApply;

    /** @var string|null */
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
            'DescriptionApply' => 'Apply Custom Description',
            'Description' => 'Custom Transfer Description',
        ];
    }

    public function toApiArray(): array
    {
        return array_filter([
            'DescriptionApply' => (bool)$this->DescriptionApply,
            'Description' => $this->Description,
        ], static function ($v) {
            return $v !== null;
        });
    }
}
