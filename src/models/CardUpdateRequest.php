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
 * @property string $Nickname
 * @property int $Month
 * @property int $Year
 */
class CardUpdateRequest extends Model
{
    public $PartnerBased;
    public $PartnerIdentity;
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $UniqueCode;
    public $Nickname;
    public $Month;
    public $Year;

    public function rules()
    {
        return [
            [['RelationalId1', 'UniqueCode', 'Nickname', 'Month', 'Year'], 'required'],
            [['PartnerBased'], 'boolean'],
            [['PartnerIdentity', 'RelationalId1', 'RelationalId2', 'RelationalId3', 'UniqueCode', 'Nickname'], 'string'],
            [['Month'], 'integer', 'min' => 1, 'max' => 12],
            [['Year'], 'integer', 'min' => 1000, 'max' => 9999],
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
            'Nickname' => 'Card nickname',
            'Month' => 'Expiry month',
            'Year' => 'Expiry year',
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
            'Nickname' => $this->Nickname,
            'Month' => $this->Month !== null ? (int)$this->Month : null,
            'Year' => $this->Year !== null ? (int)$this->Year : null,
        ], fn($v) => $v !== null);
    }
}
