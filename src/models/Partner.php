<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Partner Model for Card
 * 
 * @property bool|null $PartnerBased
 * @property string|null $PartnerIdentity
 */
class Partner extends Model
{
    public $PartnerBased;
    public $PartnerIdentity;

    public function rules()
    {
        return [
            [['PartnerBased'], 'boolean'],
            [['PartnerIdentity'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PartnerBased' => 'Partner Based',
            'PartnerIdentity' => 'Partner Identity',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PartnerBased' => $this->PartnerBased !== null ? (bool)$this->PartnerBased : null,
            'PartnerIdentity' => $this->PartnerIdentity,
        ], fn($v) => $v !== null);
    }
}