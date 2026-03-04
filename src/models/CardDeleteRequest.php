<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property bool|null $PartnerBased
 * @property string|null $PartnerIdentity
 * @property string $RelationalId1
 * @property string|null $RelationalId2
 * @property string|null $RelationalId3
 * @property string $UniqueCode
 */
class CardDeleteRequest extends Model
{
    public $PartnerBased;
    public $PartnerIdentity;
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $UniqueCode;

    public function rules()
    {
        return [
            [['RelationalId1', 'UniqueCode'], 'required'],
            [['PartnerBased'], 'boolean'],
            [['PartnerIdentity', 'RelationalId1', 'RelationalId2', 'RelationalId3', 'UniqueCode'], 'string'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'PartnerBased' => 'Partner based',
            'PartnerIdentity' => 'Partner identity',
            'RelationalId1' => 'Relational ID 1',
            'RelationalId2' => 'Relational ID 2',
            'RelationalId3' => 'Relational ID 3',
            'UniqueCode' => 'Unique card code',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'PartnerBased' => $this->PartnerBased,
            'PartnerIdentity' => $this->PartnerIdentity,
            'RelationalId1' => $this->RelationalId1,
            'RelationalId2' => $this->RelationalId2,
            'RelationalId3' => $this->RelationalId3,
            'UniqueCode' => $this->UniqueCode,
        ], fn($v) => $v !== null);
    }
}
